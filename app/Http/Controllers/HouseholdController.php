<?php

namespace App\Http\Controllers;

use App\Models\Household;
use App\Models\Inhabitant;
use App\Models\HouseholdMember;
use App\Models\Barangay;
use App\Services\HouseholdTreeService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class HouseholdController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:households.view')->only(['index', 'show']);
        $this->middleware('can:households.create')->only(['create', 'store']);
        $this->middleware('can:households.edit')->only(['edit', 'update', 'addMember', 'removeMember']);
        $this->middleware('can:households.delete')->only(['destroy']);
    }

    /**
     * Display a listing of households.
     */
    public function index(Request $request): View
    {
        $query = Household::with(['barangay', 'head', 'creator'])
            ->withCount('members');

        // Apply barangay scope for non-admin users
        if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
            $query->where('barangay_id', Auth::user()->barangay_id);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('household_id', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('zone', 'like', "%{$search}%")
                  ->orWhereHas('head', function ($q) use ($search) {
                      $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by barangay (for admin users)
        if ($request->filled('barangay_id') && Auth::user()->hasRole(['admin', 'super_admin'])) {
            $query->where('barangay_id', $request->get('barangay_id'));
        }

        // Filter by zone
        if ($request->filled('zone')) {
            $query->where('zone', $request->get('zone'));
        }

        // Filter by household type
        if ($request->filled('household_type')) {
            $query->where('household_type', $request->get('household_type'));
        }

        // Filter by income bracket
        if ($request->filled('income_bracket')) {
            $query->where('income_bracket', $request->get('income_bracket'));
        }

        // Filter by member count range
        if ($request->filled('min_members')) {
            $query->where('member_count', '>=', $request->get('min_members'));
        }
        if ($request->filled('max_members')) {
            $query->where('member_count', '<=', $request->get('max_members'));
        }

        // Sort by
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');
        
        $validSortColumns = ['household_id', 'address', 'zone', 'member_count', 'created_at'];
        if (in_array($sortBy, $validSortColumns)) {
            $query->orderBy($sortBy, $sortDirection);
        }

        $households = $query->paginate(20)->withQueryString();

        // Get filter options
        $barangays = Auth::user()->hasRole(['admin', 'super_admin']) 
            ? Barangay::orderBy('name')->get()
            : collect([Auth::user()->barangay]);

        $zones = Household::select('zone')
            ->whereNotNull('zone')
            ->when(!Auth::user()->hasRole(['admin', 'super_admin']), function ($q) {
                return $q->where('barangay_id', Auth::user()->barangay_id);
            })
            ->distinct()
            ->orderBy('zone')
            ->pluck('zone');

        return view('households.index', compact(
            'households', 
            'barangays', 
            'zones'
        ));
    }

    /**
     * Show the form for creating a new household.
     */
    public function create(): View
    {
        $barangays = Auth::user()->hasRole(['admin', 'super_admin']) 
            ? Barangay::orderBy('name')->get()
            : collect([Auth::user()->barangay]);

        // Get available inhabitants for head of household 
        // (those not already heads and not members of other households)
        $userBarangay = Auth::user()->barangay;
        $availableHeads = Inhabitant::select('id', 'first_name', 'last_name', 'middle_name')
            // For head selection, restrict to user's barangay (admins can only create households in their assigned barangay)
            ->where('barangay_id', $userBarangay ? $userBarangay->id : null)
            // Exclude those already heads of other households
            ->whereNotIn('id', function ($query) {
                $query->select('head_id')
                      ->from('households')
                      ->whereNotNull('head_id');
            })
            // Exclude those who are already active members of any household
            ->whereNotIn('id', function ($query) {
                $query->select('inhabitant_id')
                      ->from('household_members')
                      ->where('status', 'active');
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get()
            ->map(function ($inhabitant) {
                return [
                    'id' => $inhabitant->id,
                    'name' => $inhabitant->full_name
                ];
            });

        return view('households.create', compact('barangays', 'availableHeads'));
    }

    /**
     * Store a newly created household in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'head_id' => 'nullable|exists:inhabitants,id',
            'address' => 'required|string|max:500',
            'zone' => 'nullable|string|max:20',
            'household_type' => ['nullable', Rule::in(array_keys(Household::getHouseholdTypeOptions()))],
            'household_unit' => ['nullable', Rule::in(array_keys(Household::getHouseholdUnitOptions()))],
            'income_bracket' => 'nullable|in:low,medium,high',
            'housing_tenure' => 'nullable|in:owned,rented,rent_free,informal_settler,caretaker',
            'water_source' => 'nullable|in:faucet,deep_well,shallow_well,public_standpipe,spring,rainwater,water_vendor,other',
            'sanitation_type' => 'nullable|in:water_sealed,pit_latrine,open_pit,none',
            'electricity_source' => 'nullable|in:grid,solar,generator,none',
            'latitude' => 'nullable|numeric|between:14.3,14.8',
            'longitude' => 'nullable|numeric|between:120.8,121.1',
            'location_accuracy' => 'nullable|in:manual,gps_device,google_maps,geocoded,approximate',
            'map_notes' => 'nullable|string|max:500',
            'barangay_id' => 'required|exists:barangays,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Ensure user can only create households in their assigned barangay (unless admin)
        if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
            $validated['barangay_id'] = Auth::user()->barangay_id;
        }

        DB::beginTransaction();
        
        try {
            // Generate household ID
            $year = date('Y');
            $barangay = Barangay::find($validated['barangay_id']);
            $lastHousehold = Household::where('household_id', 'like', "HH-{$barangay->code}-{$year}-%")
                ->orderBy('household_id', 'desc')
                ->first();
            
            if ($lastHousehold) {
                $lastNumber = (int) substr($lastHousehold->household_id, -4);
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }
            
            $validated['household_id'] = sprintf('HH-%s-%s-%04d', $barangay->code, $year, $nextNumber);
            $validated['created_by'] = Auth::id();
            $validated['status'] = 'active';
            $validated['registered_at'] = now();

            $household = Household::create($validated);

            // If a head is selected, add them as a household member
            if ($validated['head_id']) {
                HouseholdMember::create([
                    'household_id' => $household->id,
                    'inhabitant_id' => $validated['head_id'],
                    'relationship_to_head' => 'self',
                    'date_joined' => now(),
                    'status' => 'active',
                    'is_primary_residence' => true,
                ]);
                
                // Update member count
                $household->updateMemberCount();
            }

            DB::commit();

            return redirect()
                ->route('households.show', $household)
                ->with('success', 'Household created successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()
                ->withInput()
                ->with('error', 'Failed to create household. Please try again.');
        }
    }

    /**
     * Display the specified household.
     */
    public function show(Household $household): View
    {
        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin']) && $household->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'Access denied to this household.');
        }

        $household->load([
            'barangay',
            'head',
            'creator',
            'updater',
            'householdMembers.inhabitant',
            'members' => function ($query) {
                $query->orderBy('household_members.relationship_to_head')
                      ->orderBy('household_members.date_joined');
            }
        ]);

        // Get available inhabitants to add as members 
        // (excluding current members and those already in other households)
        $currentMemberIds = $household->members->pluck('id')->toArray();
        $availableMembers = Inhabitant::select('id', 'first_name', 'last_name', 'middle_name', 'birth_date')
            // Restrict to household's barangay for all users (not just non-admins)
            ->where('barangay_id', $household->barangay_id)
            // Exclude current members of this household
            ->whereNotIn('id', $currentMemberIds)
            // Exclude inhabitants who are already active members of any household
            ->whereNotIn('id', function ($query) {
                $query->select('inhabitant_id')
                      ->from('household_members')
                      ->where('status', 'active');
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get()
            ->map(function ($inhabitant) {
                return [
                    'id' => $inhabitant->id,
                    'name' => $inhabitant->full_name,
                    'age' => $inhabitant->age
                ];
            });

        return view('households.show', compact('household', 'availableMembers'));
    }

    /**
     * Show the form for editing the specified household.
     */
    public function edit(Household $household): View
    {
        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin']) && $household->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'Access denied to this household.');
        }

        $barangays = Auth::user()->hasRole(['admin', 'super_admin']) 
            ? Barangay::orderBy('name')->get()
            : collect([Auth::user()->barangay]);

        // Get available inhabitants for head of household 
        // (including current head, excluding others who are heads or active members)
        $availableHeads = Inhabitant::select('id', 'first_name', 'last_name', 'middle_name')
            // Restrict to household's barangay
            ->where('barangay_id', $household->barangay_id)
            ->where(function ($query) use ($household) {
                $query->where(function ($subQuery) use ($household) {
                    // Include current head (allow keeping or changing)
                    $subQuery->where('id', $household->head_id);
                })
                ->orWhere(function ($subQuery) {
                    // Include those not heads of other households AND not active members of any household
                    $subQuery->whereNotIn('id', function ($headQuery) {
                        $headQuery->select('head_id')
                                 ->from('households')
                                 ->whereNotNull('head_id');
                    })
                    ->whereNotIn('id', function ($memberQuery) {
                        $memberQuery->select('inhabitant_id')
                                   ->from('household_members')
                                   ->where('status', 'active');
                    });
                });
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get()
            ->map(function ($inhabitant) {
                return [
                    'id' => $inhabitant->id,
                    'name' => $inhabitant->full_name
                ];
            });

        return view('households.edit', compact('household', 'barangays', 'availableHeads'));
    }

    /**
     * Update the specified household in storage.
     */
    public function update(Request $request, Household $household): RedirectResponse
    {
        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin']) && $household->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'Access denied to this household.');
        }

        $validated = $request->validate([
            'head_id' => 'nullable|exists:inhabitants,id',
            'address' => 'required|string|max:500',
            'zone' => 'nullable|string|max:20',
            'household_type' => ['nullable', Rule::in(array_keys(Household::getHouseholdTypeOptions()))],
            'household_unit' => ['nullable', Rule::in(array_keys(Household::getHouseholdUnitOptions()))],
            'income_bracket' => 'nullable|in:low,medium,high',
            'housing_tenure' => 'nullable|in:owned,rented,rent_free,informal_settler,caretaker',
            'water_source' => 'nullable|in:faucet,deep_well,shallow_well,public_standpipe,spring,rainwater,water_vendor,other',
            'sanitation_type' => 'nullable|in:water_sealed,pit_latrine,open_pit,none',
            'electricity_source' => 'nullable|in:grid,solar,generator,none',
            'latitude' => 'nullable|numeric|between:14.3,14.8',
            'longitude' => 'nullable|numeric|between:120.8,121.1',
            'location_accuracy' => 'nullable|in:manual,gps_device,google_maps,geocoded,approximate',
            'map_notes' => 'nullable|string|max:500',
            'barangay_id' => 'required|exists:barangays,id',
            'notes' => 'nullable|string|max:1000',
            'status' => 'required|in:active,inactive,archived',
        ]);

        // Ensure user can only update households in their assigned barangay (unless admin)
        if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
            $validated['barangay_id'] = Auth::user()->barangay_id;
        }

        DB::beginTransaction();
        
        try {
            $validated['updated_by'] = Auth::id();
            
            // Handle head of household change
            $oldHeadId = $household->head_id;
            $newHeadId = $validated['head_id'];
            
            $household->update($validated);

            if ($oldHeadId !== $newHeadId) {
                // Remove old head's "self" relationship if exists
                if ($oldHeadId) {
                    HouseholdMember::where('household_id', $household->id)
                        ->where('inhabitant_id', $oldHeadId)
                        ->where('relationship_to_head', 'self')
                        ->delete();
                }
                
                // Add new head as member if not already a member
                if ($newHeadId) {
                    $existingMember = HouseholdMember::where('household_id', $household->id)
                        ->where('inhabitant_id', $newHeadId)
                        ->first();
                    
                    if ($existingMember) {
                        $existingMember->update([
                            'relationship_to_head' => 'self',
                            'is_primary_residence' => true
                        ]);
                    } else {
                        HouseholdMember::create([
                            'household_id' => $household->id,
                            'inhabitant_id' => $newHeadId,
                            'relationship_to_head' => 'self',
                            'date_joined' => now(),
                            'status' => 'active',
                            'is_primary_residence' => true,
                        ]);
                    }
                }
                
                // Update member count
                $household->updateMemberCount();
            }

            DB::commit();

            return redirect()
                ->route('households.show', $household)
                ->with('success', 'Household updated successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()
                ->withInput()
                ->with('error', 'Failed to update household. Please try again.');
        }
    }

    /**
     * Remove the specified household from storage.
     */
    public function destroy(Household $household): RedirectResponse
    {
        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin']) && $household->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'Access denied to this household.');
        }

        try {
            $household->delete();
            
            return redirect()
                ->route('households.index')
                ->with('success', 'Household deleted successfully.');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to delete household. Please try again.');
        }
    }

    /**
     * Add a member to the household.
     */
    public function addMember(Request $request, Household $household): RedirectResponse
    {
        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin']) && $household->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'Access denied to this household.');
        }

        // Log the incoming request data for debugging
        \Log::info('Add member request data', [
            'household_id' => $household->id,
            'request_data' => $request->all()
        ]);

        $validated = $request->validate([
            'inhabitant_id' => 'required|exists:inhabitants,id',
            'relationship_to_head' => 'required|string|max:50',
            'is_primary_residence' => 'boolean',
            'date_joined' => 'nullable|date|before_or_equal:today',
        ]);

        // Check if inhabitant is already a member
        $existingMember = HouseholdMember::where('household_id', $household->id)
            ->where('inhabitant_id', $validated['inhabitant_id'])
            ->first();

        if ($existingMember) {
            return back()->with('error', 'This person is already a member of this household.');
        }

        try {
            HouseholdMember::create([
                'household_id' => $household->id,
                'inhabitant_id' => $validated['inhabitant_id'],
                'relationship_to_head' => $validated['relationship_to_head'],
                'date_joined' => $validated['date_joined'] ?? now(),
                'status' => 'active',
                'is_primary_residence' => $validated['is_primary_residence'] ?? false,
            ]);

            // Update member count
            $household->updateMemberCount();

            return back()->with('success', 'Member added to household successfully.');
        } catch (\Exception $e) {
            // Log the actual error for debugging
            \Log::error('Failed to add member to household', [
                'household_id' => $household->id,
                'inhabitant_id' => $validated['inhabitant_id'] ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('error', 'Failed to add member to household: ' . $e->getMessage());
        }
    }

    /**
     * Remove a member from the household.
     */
    public function removeMember(Household $household, $householdMember): RedirectResponse
    {
        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin']) && $household->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'Access denied to this household.');
        }

        // Find the household member record
        $member = HouseholdMember::where('household_id', $household->id)
            ->where('id', $householdMember)
            ->firstOrFail();

        try {
            // Update the member record to show they left
            $member->update([
                'date_left' => now(),
                'status' => 'inactive'
            ]);

            // If this was the head of household, clear the head_id
            if ($household->head_id === $member->inhabitant_id) {
                $household->update(['head_id' => null]);
            }

            // Update member count
            $household->updateMemberCount();

            return back()->with('success', 'Member removed from household successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to remove member from household.');
        }
    }

    /**
     * Show trashed (soft-deleted) households.
     */
    public function trashed(Request $request): View
    {
        $query = Household::onlyTrashed()
            ->with(['barangay', 'head', 'creator']);

        // Apply barangay scope based on user permissions
        if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
            $query->where('barangay_id', Auth::user()->barangay_id);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('household_number', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhereHas('head', function($headQuery) use ($search) {
                      $headQuery->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%");
                  });
            });
        }

        $households = $query->orderBy('deleted_at', 'desc')->paginate(20);

        return view('households.trashed', compact('households'));
    }

    /**
     * Restore a soft-deleted household.
     */
    public function restore(int $id): RedirectResponse
    {
        try {
            $household = Household::withTrashed()->findOrFail($id);
            
            // Check barangay access
            if (!Auth::user()->hasRole(['admin', 'super_admin']) && $household->barangay_id !== Auth::user()->barangay_id) {
                abort(403, 'Access denied to this household.');
            }

            $household->restore();

            return redirect()
                ->route('households.show', $household)
                ->with('success', 'Household restored successfully.');

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to restore household: ' . $e->getMessage());
        }
    }

    /**
     * Force delete a household (permanent deletion).
     */
    public function forceDestroy(int $id): RedirectResponse
    {
        try {
            $household = Household::withTrashed()->findOrFail($id);
            
            // Check barangay access
            if (!Auth::user()->hasRole(['admin', 'super_admin']) && $household->barangay_id !== Auth::user()->barangay_id) {
                abort(403, 'Access denied to this household.');
            }

            // Remove all household members first
            $household->members()->detach();
            
            $household->forceDelete();

            return redirect()
                ->route('households.index')
                ->with('success', 'Household permanently deleted.');

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to permanently delete household: ' . $e->getMessage());
        }
    }

    /**
     * Bulk restore households.
     */
    public function bulkRestore(Request $request): RedirectResponse
    {
        $request->validate([
            'household_ids' => 'required|array',
            'household_ids.*' => 'integer|exists:households,id'
        ]);

        try {
            $households = Household::withTrashed()
                ->whereIn('id', $request->household_ids);

            // Apply barangay scope
            if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
                $households->where('barangay_id', Auth::user()->barangay_id);
            }

            $count = $households->count();
            $households->restore();

            return back()->with('success', "Successfully restored {$count} households.");

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to restore households: ' . $e->getMessage());
        }
    }

    /**
     * Bulk force delete households.
     */
    public function bulkForceDestroy(Request $request): RedirectResponse
    {
        $request->validate([
            'household_ids' => 'required|array',
            'household_ids.*' => 'integer|exists:households,id'
        ]);

        try {
            $households = Household::withTrashed()
                ->whereIn('id', $request->household_ids);

            // Apply barangay scope
            if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
                $households->where('barangay_id', Auth::user()->barangay_id);
            }

            // Remove all household members for each household
            foreach ($households->get() as $household) {
                $household->members()->detach();
            }

            $count = $households->count();
            $households->forceDelete();

            return back()->with('success', "Successfully permanently deleted {$count} households.");

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to permanently delete households: ' . $e->getMessage());
        }
    }

    /**
     * Display the family tree for a household.
     */
    public function tree(Household $household): View
    {
        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin']) && $household->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'Access denied to this household.');
        }

        $treeService = new HouseholdTreeService();
        $treeData = $treeService->generateFamilyTree($household);
        $familySummary = $treeService->generateFamilySummary($household);

        return view('households.tree', compact('household', 'treeData', 'familySummary'));
    }

    /**
     * Get family tree data as JSON for AJAX requests.
     */
    public function treeData(Household $household): JsonResponse
    {
        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin']) && $household->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'Access denied to this household.');
        }

        $treeService = new HouseholdTreeService();
        $treeData = $treeService->generateFamilyTree($household);

        return response()->json($treeData);
    }

    /**
     * Get family summary data as JSON.
     */
    public function familySummary(Household $household): JsonResponse
    {
        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin']) && $household->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'Access denied to this household.');
        }

        $treeService = new HouseholdTreeService();
        $summary = $treeService->generateFamilySummary($household);

        return response()->json([
            'success' => true,
            'summary' => $summary
        ]);
    }

    /**
     * Export family tree as PDF.
     */
    public function exportTree(Household $household): \Illuminate\Http\Response
    {
        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin']) && $household->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'Access denied to this household.');
        }

        $treeService = new HouseholdTreeService();
        $treeData = $treeService->generateFamilyTree($household);
        $familySummary = $treeService->generateFamilySummary($household);

        $data = [
            'household' => $household->load(['barangay', 'head']),
            'treeData' => $treeData,
            'familySummary' => $familySummary,
            'generated_at' => now(),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.household-tree-pdf', $data);
        $pdf->setPaper('A4', 'landscape');

        $filename = "household_tree_{$household->household_number}_" . now()->format('Y-m-d_H-i-s') . ".pdf";

        return $pdf->download($filename);
    }

    /**
     * Validate and suggest relationship improvements.
     */
    public function validateRelationships(Household $household): JsonResponse
    {
        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin']) && $household->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'Access denied to this household.');
        }

        $members = $household->activeMembers()->with('pivot')->get();
        $issues = [];
        $suggestions = [];

        // Check for missing head
        $headCount = $members->where('pivot.relationship_to_head', 'head')->count();
        if ($headCount === 0) {
            $issues[] = [
                'type' => 'missing_head',
                'severity' => 'error',
                'message' => 'No household head assigned'
            ];
        } elseif ($headCount > 1) {
            $issues[] = [
                'type' => 'multiple_heads',
                'severity' => 'error',
                'message' => 'Multiple household heads assigned'
            ];
        }

        // Check for age-inappropriate relationships
        foreach ($members as $member) {
            if (in_array($member->pivot->relationship_to_head, ['child', 'stepchild', 'adopted_child', 'foster_child'])) {
                if ($member->age >= 18) {
                    $suggestions[] = [
                        'type' => 'adult_child',
                        'severity' => 'info',
                        'message' => "{$member->full_name} is {$member->age} years old but listed as 'child'. Consider updating to 'adult child' or reviewing relationship.",
                        'member_id' => $member->id
                    ];
                }
            }
        }

        // Check for potential spouse relationships
        $marriedMembers = $members->whereIn('civil_status', ['married', 'live_in']);
        if ($marriedMembers->count() >= 2) {
            $spouseCount = $members->whereIn('pivot.relationship_to_head', ['spouse', 'partner'])->count();
            if ($spouseCount === 0) {
                $suggestions[] = [
                    'type' => 'missing_spouse_relationship',
                    'severity' => 'warning',
                    'message' => 'Multiple married members but no spouse relationships defined'
                ];
            }
        }

        return response()->json([
            'success' => true,
            'issues' => $issues,
            'suggestions' => $suggestions,
            'total_issues' => count($issues),
            'total_suggestions' => count($suggestions)
        ]);
    }
}
