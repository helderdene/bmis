<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Barangay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ProgramController extends Controller
{
    /**
     * Display a listing of the programs.
     */
    public function index(Request $request)
    {
        // Check permission
        Gate::authorize('programs.view');

        $query = Program::with(['creator'])
                        ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('scope')) {
            $query->where('scope', $request->scope);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('program_code', 'like', '%' . $request->search . '%');
            });
        }

        // Scope by user permissions
        if (!Auth::user()->hasPermissionTo('programs.manage_all')) {
            // Limit to barangay-scoped programs or user's barangay
            $query->where(function ($q) {
                $q->where('scope', 'barangay')
                  ->orWhere('scope', 'national')
                  ->orWhere('scope', 'city');
            });
        }

        $programs = $query->paginate(15);

        return view('programs.index', compact('programs'));
    }

    /**
     * Show the form for creating a new program.
     */
    public function create()
    {
        Gate::authorize('programs.create');
        
        return view('programs.create');
    }

    /**
     * Store a newly created program in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('programs.create');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:cash_assistance,food_assistance,medical_assistance,educational_assistance,livelihood,infrastructure,disaster_relief,senior_citizen,pwd_assistance,housing,other',
            'scope' => 'required|in:national,city,district,barangay',
            'benefit_type' => 'required|in:one_time,recurring,as_needed',
            'benefit_amount' => 'nullable|numeric|min:0',
            'benefit_description' => 'nullable|string|max:500',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'registration_deadline' => 'nullable|date|before_or_equal:end_date',
            'max_beneficiaries' => 'nullable|integer|min:1',
            'total_budget' => 'nullable|numeric|min:0',
            'implementing_agency' => 'nullable|string|max:255',
            'funding_source' => 'nullable|string|max:255',
            'program_code' => 'nullable|string|max:50|unique:programs,program_code',
            'eligibility_criteria' => 'nullable|array',
            'required_documents' => 'nullable|array',
            'distribution_schedule' => 'nullable|array',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();

        $program = Program::create($validated);

        return redirect()->route('programs.show', $program)
                        ->with('success', 'Program created successfully.');
    }

    /**
     * Display the specified program.
     */
    public function show(Program $program)
    {
        Gate::authorize('programs.view');

        $program->load([
            'creator',
            'beneficiaries' => function ($query) {
                $query->with(['inhabitant', 'barangay'])
                      ->latest('registered_date');
            },
            'distributions' => function ($query) {
                $query->with(['inhabitant', 'barangay'])
                      ->latest('created_at');
            }
        ]);

        // Get statistics
        $stats = [
            'total_beneficiaries' => $program->beneficiaries()->count(),
            'approved_beneficiaries' => $program->beneficiaries()->where('status', 'approved')->count(),
            'pending_beneficiaries' => $program->beneficiaries()->where('status', 'registered')->count(),
            'total_distributed' => $program->distributions()->where('status', 'completed')->sum('distributed_amount'),
            'pending_distributions' => $program->distributions()->whereIn('status', ['scheduled', 'distributed', 'received'])->count(),
            'verified_distributions' => $program->distributions()->where('verified', true)->count(),
        ];

        return view('programs.show', compact('program', 'stats'));
    }

    /**
     * Show the form for editing the specified program.
     */
    public function edit(Program $program)
    {
        Gate::authorize('programs.edit');

        $barangays = Barangay::orderBy('name')->get();

        return view('programs.edit', compact('program', 'barangays'));
    }

    /**
     * Update the specified program in storage.
     */
    public function update(Request $request, Program $program)
    {
        Gate::authorize('programs.edit');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:cash_assistance,food_assistance,medical_assistance,educational_assistance,livelihood,infrastructure,disaster_relief,senior_citizen,pwd_assistance,housing,other',
            'scope' => 'required|in:national,city,district,barangay',
            'status' => 'required|in:active,inactive,completed,suspended',
            'benefit_type' => 'required|in:one_time,recurring,as_needed',
            'benefit_amount' => 'nullable|numeric|min:0',
            'benefit_description' => 'nullable|string|max:500',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'registration_deadline' => 'nullable|date|before_or_equal:end_date',
            'max_beneficiaries' => 'nullable|integer|min:1',
            'total_budget' => 'nullable|numeric|min:0',
            'allocated_budget' => 'nullable|numeric|min:0',
            'implementing_agency' => 'nullable|string|max:255',
            'funding_source' => 'nullable|string|max:255',
            'program_code' => 'nullable|string|max:50|unique:programs,program_code,' . $program->id,
            'eligibility_criteria' => 'nullable|array',
            'required_documents' => 'nullable|array',
            'distribution_schedule' => 'nullable|array',
            'notes' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::id();

        $program->update($validated);

        return redirect()->route('programs.show', $program)
                        ->with('success', 'Program updated successfully.');
    }

    /**
     * Remove the specified program from storage.
     */
    public function destroy(Program $program)
    {
        Gate::authorize('programs.delete');

        // Check if program has beneficiaries
        if ($program->beneficiaries()->exists()) {
            return redirect()->route('programs.show', $program)
                            ->with('error', 'Cannot delete program with existing beneficiaries.');
        }

        $program->delete();

        return redirect()->route('programs.index')
                        ->with('success', 'Program deleted successfully.');
    }

    /**
     * Show program statistics and analytics.
     */
    public function analytics(Program $program)
    {
        Gate::authorize('programs.view');

        $program->load(['beneficiaries', 'distributions']);

        // Beneficiary statistics by status
        $beneficiaryStats = $program->beneficiaries()
                                  ->selectRaw('status, COUNT(*) as count')
                                  ->groupBy('status')
                                  ->pluck('count', 'status')
                                  ->toArray();

        // Distribution statistics by status
        $distributionStats = $program->distributions()
                                   ->selectRaw('status, COUNT(*) as count')
                                   ->groupBy('status')
                                   ->pluck('count', 'status')
                                   ->toArray();

        // Beneficiaries by barangay
        $beneficiariesByBarangay = $program->beneficiaries()
                                         ->with('barangay')
                                         ->get()
                                         ->groupBy('barangay.name')
                                         ->map->count()
                                         ->sortDesc();

        // Monthly distribution amounts
        $monthlyDistributions = $program->distributions()
                                       ->selectRaw('YEAR(distributed_date) as year, MONTH(distributed_date) as month, SUM(distributed_amount) as total')
                                       ->whereNotNull('distributed_date')
                                       ->where('status', 'completed')
                                       ->groupBy('year', 'month')
                                       ->orderBy('year')
                                       ->orderBy('month')
                                       ->get();

        return view('programs.analytics', compact(
            'program', 
            'beneficiaryStats', 
            'distributionStats', 
            'beneficiariesByBarangay', 
            'monthlyDistributions'
        ));
    }

    /**
     * Export program data.
     */
    public function export(Program $program, Request $request)
    {
        Gate::authorize('programs.view');

        $format = $request->get('format', 'excel');
        
        // TODO: Implement export functionality
        // This would typically use Laravel Excel or similar
        
        return redirect()->back()
                        ->with('info', 'Export functionality will be implemented soon.');
    }

    /**
     * Duplicate a program.
     */
    public function duplicate(Program $program)
    {
        Gate::authorize('programs.create');

        $newProgram = $program->replicate();
        $newProgram->name = $program->name . ' (Copy)';
        $newProgram->program_code = null; // Will need new unique code
        $newProgram->status = 'inactive'; // Start as inactive
        $newProgram->created_by = Auth::id();
        $newProgram->updated_by = Auth::id();
        $newProgram->allocated_budget = 0; // Reset allocated budget
        $newProgram->save();

        return redirect()->route('programs.edit', $newProgram)
                        ->with('success', 'Program duplicated successfully. Please review and update the details.');
    }

    /**
     * Get programs for API/AJAX requests.
     */
    public function apiIndex(Request $request)
    {
        Gate::authorize('programs.view');

        $query = Program::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('scope')) {
            $query->where('scope', $request->scope);
        }

        if ($request->filled('accepting_registrations')) {
            $query->acceptingRegistrations();
        }

        $programs = $query->select(['id', 'name', 'type', 'status', 'benefit_amount'])
                         ->get();

        return response()->json($programs);
    }
}
