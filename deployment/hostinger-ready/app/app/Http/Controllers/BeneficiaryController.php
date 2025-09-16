<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\ProgramBeneficiary;
use App\Models\Inhabitant;
use App\Models\Barangay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

class BeneficiaryController extends Controller
{
    /**
     * Display a listing of beneficiaries.
     */
    public function index(Request $request)
    {
        Gate::authorize('beneficiaries.view');

        $query = ProgramBeneficiary::with(['program', 'inhabitant', 'barangay', 'registeredBy'])
                                  ->orderBy('registered_date', 'desc');

        // Apply barangay scope for non-admin users
        if (!Auth::user()->hasPermissionTo('barangay.manage_all')) {
            $query->where('barangay_id', Auth::user()->barangay_id);
        }

        // Apply filters
        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('barangay_id') && Auth::user()->hasPermissionTo('barangay.manage_all')) {
            $query->where('barangay_id', $request->barangay_id);
        }

        if ($request->filled('eligibility_verified')) {
            $query->where('eligibility_verified', $request->boolean('eligibility_verified'));
        }

        if ($request->filled('search')) {
            $query->whereHas('inhabitant', function ($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request->search . '%')
                  ->orWhere('last_name', 'like', '%' . $request->search . '%')
                  ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%' . $request->search . '%']);
            });
        }

        $beneficiaries = $query->paginate(15);

        // Get filter options
        $programs = Program::active()->select('id', 'name')->get();
        $barangays = Auth::user()->hasPermissionTo('barangay.manage_all') 
                    ? Barangay::orderBy('name')->get() 
                    : collect();

        return view('beneficiaries.index', compact('beneficiaries', 'programs', 'barangays'));
    }

    /**
     * Show the form for registering a new beneficiary.
     */
    public function create(Request $request)
    {
        Gate::authorize('beneficiaries.register');

        $programId = $request->get('program_id');
        $inhabitantId = $request->get('inhabitant_id');

        $programs = Program::acceptingRegistrations()
                          ->select('id', 'name', 'type', 'benefit_amount')
                          ->get();

        $selectedProgram = $programId ? Program::find($programId) : null;
        $selectedInhabitant = $inhabitantId ? Inhabitant::find($inhabitantId) : null;

        // Get inhabitants for selection (scoped by barangay if user doesn't have manage_all permission)
        $inhabitantsQuery = Inhabitant::where('status', 'active')
                                    ->with('barangay') // Eager load barangay to avoid N+1 queries
                                    ->orderBy('last_name')
                                    ->orderBy('first_name');

        // If user can't manage all barangays, limit to their barangay
        if (!Auth::user()->hasPermissionTo('barangay.manage_all')) {
            $userBarangay = Auth::user()->barangay;
            if ($userBarangay) {
                $inhabitantsQuery->where('barangay_id', $userBarangay->id);
            } else {
                // If user has no barangay assigned, return empty collection
                $inhabitantsQuery->whereRaw('1 = 0');
            }
        }

        $inhabitants = $inhabitantsQuery->get();

        return view('beneficiaries.create', compact(
            'programs', 
            'inhabitants', 
            'selectedProgram', 
            'selectedInhabitant'
        ));
    }

    /**
     * Store a newly registered beneficiary.
     */
    public function store(Request $request)
    {
        Gate::authorize('beneficiaries.register');

        // Handle different registration types
        $registrationType = $request->input('registration_type', 'single');

        if ($registrationType === 'single') {
            return $this->storeSingle($request);
        }

        // For compatibility with existing forms
        return $this->storeSingle($request);
    }

    /**
     * Store a single beneficiary registration.
     */
    private function storeSingle(Request $request)
    {
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'inhabitant_id' => 'required|exists:inhabitants,id',
            'priority_level' => 'required|in:high,medium,low',
            'notes' => 'nullable|string|max:1000',
            'registered_at' => 'required|date',
        ]);

        $program = Program::findOrFail($validated['program_id']);
        $inhabitant = Inhabitant::findOrFail($validated['inhabitant_id']);

        // Verify program is accepting registrations
        if (!$program->is_accepting_registrations) {
            return redirect()->back()
                            ->withErrors(['program_id' => 'This program is not currently accepting registrations.'])
                            ->withInput();
        }

        // Verify inhabitant belongs to user's barangay (for non-admin users)
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $inhabitant->barangay_id !== Auth::user()->barangay_id) {
            return redirect()->back()
                            ->withErrors(['inhabitant_id' => 'You can only register inhabitants from your barangay.'])
                            ->withInput();
        }

        // Check if already registered
        $existing = ProgramBeneficiary::where('program_id', $program->id)
                                    ->where('inhabitant_id', $inhabitant->id)
                                    ->first();

        if ($existing) {
            return redirect()->back()
                            ->withErrors(['inhabitant_id' => 'This inhabitant is already registered for this program.'])
                            ->withInput();
        }

        // Check eligibility
        if (!$program->isInhabitantEligible($inhabitant)) {
            return redirect()->back()
                            ->withErrors(['inhabitant_id' => 'This inhabitant does not meet the program eligibility criteria.'])
                            ->withInput();
        }

        DB::transaction(function () use ($validated, $program, $inhabitant) {
            $beneficiary = ProgramBeneficiary::create([
                'program_id' => $program->id,
                'inhabitant_id' => $inhabitant->id,
                'barangay_id' => $inhabitant->barangay_id,
                'status' => 'registered',
                'registered_date' => now(),
                'registration_notes' => $validated['registration_notes'],
                'submitted_documents' => $validated['submitted_documents'] ?? [],
                'calculated_benefit_amount' => $program->calculateBenefitAmount($inhabitant),
                'priority_justification' => $validated['priority_justification'],
                'registered_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            // Calculate and update priority score
            $beneficiary->updatePriorityScore();
        });

        return redirect()->route('beneficiaries.index')
                        ->with('success', 'Beneficiary registered successfully.');
    }

    /**
     * Store multiple beneficiaries via bulk selection.
     */
    public function bulkStore(Request $request)
    {
        Gate::authorize('beneficiaries.register');

        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'inhabitant_ids' => 'required|array|min:1',
            'inhabitant_ids.*' => 'exists:inhabitants,id',
            'priority_level' => 'required|in:high,medium,low',
            'notes' => 'nullable|string|max:1000',
            'registered_at' => 'required|date',
        ]);

        $program = Program::findOrFail($validated['program_id']);
        $inhabitants = Inhabitant::whereIn('id', $validated['inhabitant_ids'])->get();
        
        $successCount = 0;
        $errors = [];
        $duplicates = [];

        DB::transaction(function () use ($validated, $program, $inhabitants, &$successCount, &$errors, &$duplicates) {
            foreach ($inhabitants as $inhabitant) {
                try {
                    // Check for existing registration
                    $existing = ProgramBeneficiary::where('program_id', $program->id)
                                                 ->where('inhabitant_id', $inhabitant->id)
                                                 ->first();

                    if ($existing) {
                        $duplicates[] = $inhabitant->full_name . ' (ID: ' . $inhabitant->id_number . ')';
                        continue;
                    }

                    // Check eligibility
                    if (!$program->isInhabitantEligible($inhabitant)) {
                        $errors[] = $inhabitant->full_name . ' does not meet eligibility criteria';
                        continue;
                    }

                    // Create beneficiary registration
                    $beneficiary = ProgramBeneficiary::create([
                        'program_id' => $program->id,
                        'inhabitant_id' => $inhabitant->id,
                        'barangay_id' => $inhabitant->barangay_id,
                        'status' => 'registered',
                        'registered_date' => $validated['registered_at'],
                        'notes' => $validated['notes'],
                        'calculated_benefit_amount' => $program->calculateBenefitAmount($inhabitant),
                        'registered_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Calculate and update priority score
                    $beneficiary->updatePriorityScore();

                    $successCount++;
                } catch (\Exception $e) {
                    $errors[] = $inhabitant->full_name . ': ' . $e->getMessage();
                }
            }
        });

        // Prepare success message
        $message = "Successfully registered {$successCount} beneficiaries.";
        
        if (!empty($duplicates)) {
            $message .= ' Skipped ' . count($duplicates) . ' duplicates.';
        }
        
        if (!empty($errors)) {
            $message .= ' ' . count($errors) . ' failed.';
        }

        $redirectResponse = redirect()->route('beneficiaries.index')->with('success', $message);

        if (!empty($errors)) {
            $redirectResponse->with('bulk_errors', $errors);
        }

        if (!empty($duplicates)) {
            $redirectResponse->with('bulk_duplicates', $duplicates);
        }

        return $redirectResponse;
    }

    /**
     * Import beneficiaries from CSV file.
     */
    public function csvImport(Request $request)
    {
        Gate::authorize('beneficiaries.register');

        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'csv_file' => 'required|file|mimes:csv,txt|max:5120', // 5MB max
            'registered_at' => 'required|date',
            'skip_duplicates' => 'boolean',
            'validate_inhabitants' => 'boolean',
            'send_notifications' => 'boolean',
        ]);

        $program = Program::findOrFail($validated['program_id']);
        $file = $request->file('csv_file');

        $successCount = 0;
        $errors = [];
        $duplicates = [];

        try {
            $csv = array_map('str_getcsv', file($file->getPathname()));
            $header = array_shift($csv); // Remove header row

            // Validate CSV header
            $expectedHeaders = ['inhabitant_id', 'priority_level', 'notes'];
            if (count(array_intersect($expectedHeaders, $header)) !== count($expectedHeaders)) {
                return redirect()->back()
                    ->withErrors(['csv_file' => 'Invalid CSV format. Please use the provided template.']);
            }

            DB::transaction(function () use ($csv, $validated, $program, &$successCount, &$errors, &$duplicates) {
                foreach ($csv as $row) {
                    try {
                        if (count($row) < 3) continue; // Skip incomplete rows

                        $inhabitantIdNumber = trim($row[0]);
                        $priorityLevel = trim($row[1]);
                        $notes = trim($row[2] ?? '');

                        // Validate priority level
                        if (!in_array($priorityLevel, ['high', 'medium', 'low'])) {
                            $errors[] = "Row {$inhabitantIdNumber}: Invalid priority level '{$priorityLevel}'";
                            continue;
                        }

                        // Find inhabitant
                        $inhabitant = Inhabitant::where('id_number', $inhabitantIdNumber)->first();
                        
                        if (!$inhabitant) {
                            if ($validated['validate_inhabitants']) {
                                $errors[] = "Inhabitant with ID {$inhabitantIdNumber} not found";
                                continue;
                            } else {
                                continue; // Skip if validation is disabled
                            }
                        }

                        // Check for existing registration
                        $existing = ProgramBeneficiary::where('program_id', $program->id)
                                                     ->where('inhabitant_id', $inhabitant->id)
                                                     ->first();

                        if ($existing) {
                            if ($validated['skip_duplicates']) {
                                $duplicates[] = $inhabitant->full_name . ' (ID: ' . $inhabitantIdNumber . ')';
                                continue;
                            } else {
                                $errors[] = "Duplicate registration for {$inhabitant->full_name} (ID: {$inhabitantIdNumber})";
                                continue;
                            }
                        }

                        // Check eligibility
                        if (!$program->isInhabitantEligible($inhabitant)) {
                            $errors[] = "{$inhabitant->full_name} (ID: {$inhabitantIdNumber}) does not meet eligibility criteria";
                            continue;
                        }

                        // Create beneficiary registration
                        $beneficiary = ProgramBeneficiary::create([
                            'program_id' => $program->id,
                            'inhabitant_id' => $inhabitant->id,
                            'barangay_id' => $inhabitant->barangay_id,
                            'status' => 'registered',
                            'registered_date' => $validated['registered_at'],
                            'notes' => $notes,
                            'calculated_benefit_amount' => $program->calculateBenefitAmount($inhabitant),
                            'registered_by' => Auth::id(),
                            'updated_by' => Auth::id(),
                        ]);

                        // Calculate and update priority score
                        $beneficiary->updatePriorityScore();

                        $successCount++;

                    } catch (\Exception $e) {
                        $errors[] = "Row {$inhabitantIdNumber}: " . $e->getMessage();
                    }
                }
            });

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['csv_file' => 'Error processing CSV file: ' . $e->getMessage()]);
        }

        // Prepare success message
        $message = "Successfully imported {$successCount} beneficiaries from CSV.";
        
        if (!empty($duplicates)) {
            $message .= ' Skipped ' . count($duplicates) . ' duplicates.';
        }
        
        if (!empty($errors)) {
            $message .= ' ' . count($errors) . ' failed.';
        }

        $redirectResponse = redirect()->route('beneficiaries.index')->with('success', $message);

        if (!empty($errors)) {
            $redirectResponse->with('csv_errors', $errors);
        }

        if (!empty($duplicates)) {
            $redirectResponse->with('csv_duplicates', $duplicates);
        }

        return $redirectResponse;
    }

    /**
     * Download CSV template for bulk import.
     */
    public function downloadTemplate()
    {
        Gate::authorize('beneficiaries.register');

        $csv = "inhabitant_id,priority_level,notes\n";
        $csv .= "12345,medium,Sample notes\n";
        $csv .= "67890,high,Another example\n";

        $filename = 'beneficiary_import_template_' . date('Y-m-d') . '.csv';

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Display the specified beneficiary.
     */
    public function show(ProgramBeneficiary $beneficiary)
    {
        Gate::authorize('beneficiaries.view');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $beneficiary->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only view beneficiaries from your barangay.');
        }

        $beneficiary->load([
            'program',
            'inhabitant',
            'barangay',
            'registeredBy',
            'approvedBy',
            'rejectedBy',
            'distributions' => function ($query) {
                $query->with(['distributedBy', 'verifiedBy'])
                      ->orderBy('created_at', 'desc');
            }
        ]);

        return view('beneficiaries.show', compact('beneficiary'));
    }

    /**
     * Show the form for editing beneficiary information.
     */
    public function edit(ProgramBeneficiary $beneficiary)
    {
        Gate::authorize('beneficiaries.edit');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $beneficiary->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only edit beneficiaries from your barangay.');
        }

        $beneficiary->load(['program', 'inhabitant']);

        return view('beneficiaries.edit', compact('beneficiary'));
    }

    /**
     * Update beneficiary information.
     */
    public function update(Request $request, ProgramBeneficiary $beneficiary)
    {
        Gate::authorize('beneficiaries.edit');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $beneficiary->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only edit beneficiaries from your barangay.');
        }

        $validated = $request->validate([
            'registration_notes' => 'nullable|string',
            'submitted_documents' => 'nullable|array',
            'eligibility_notes' => 'nullable|string',
            'priority_justification' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::id();

        $beneficiary->update($validated);

        // Recalculate priority score if justification changed
        if ($request->filled('priority_justification')) {
            $beneficiary->updatePriorityScore($validated['priority_justification']);
        }

        return redirect()->route('beneficiaries.show', $beneficiary)
                        ->with('success', 'Beneficiary information updated successfully.');
    }

    /**
     * Approve a beneficiary application.
     */
    public function approve(Request $request, ProgramBeneficiary $beneficiary)
    {
        Gate::authorize('beneficiaries.approve');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $beneficiary->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only approve beneficiaries from your barangay.');
        }

        if ($beneficiary->status !== 'registered') {
            return redirect()->back()
                            ->with('error', 'Only registered beneficiaries can be approved.');
        }

        $validated = $request->validate([
            'approval_notes' => 'sometimes|nullable|string',
        ]);

        $beneficiary->approve(Auth::user(), $validated['approval_notes'] ?? null);

        return redirect()->route('beneficiaries.show', $beneficiary)
                        ->with('success', 'Beneficiary approved successfully.');
    }

    /**
     * Reject a beneficiary application.
     */
    public function reject(Request $request, ProgramBeneficiary $beneficiary)
    {
        Gate::authorize('beneficiaries.reject');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $beneficiary->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only reject beneficiaries from your barangay.');
        }

        if ($beneficiary->status !== 'registered') {
            return redirect()->back()
                            ->with('error', 'Only registered beneficiaries can be rejected.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $beneficiary->reject(Auth::user(), $validated['rejection_reason']);

        return redirect()->route('beneficiaries.show', $beneficiary)
                        ->with('success', 'Beneficiary rejected.');
    }

    /**
     * Verify beneficiary eligibility.
     */
    public function verifyEligibility(Request $request, ProgramBeneficiary $beneficiary)
    {
        Gate::authorize('beneficiaries.edit');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $beneficiary->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only verify beneficiaries from your barangay.');
        }

        $validated = $request->validate([
            'eligibility_checklist' => 'nullable|array',
            'eligibility_notes' => 'nullable|string',
        ]);

        $beneficiary->verifyEligibility(
            Auth::user(), 
            $validated['eligibility_checklist'] ?? [],
            $validated['eligibility_notes']
        );

        return redirect()->route('beneficiaries.show', $beneficiary)
                        ->with('success', 'Eligibility verified successfully.');
    }

    /**
     * Submit required documents.
     */
    public function submitDocument(Request $request, ProgramBeneficiary $beneficiary)
    {
        Gate::authorize('beneficiaries.edit');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $beneficiary->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only submit documents for beneficiaries from your barangay.');
        }

        $validated = $request->validate([
            'document' => 'required|string',
        ]);

        $beneficiary->submitDocument($validated['document']);

        return redirect()->route('beneficiaries.show', $beneficiary)
                        ->with('success', 'Document submitted successfully.');
    }

    /**
     * Get beneficiary eligibility check for a program.
     */
    public function checkEligibility(Request $request)
    {
        Gate::authorize('beneficiaries.view');

        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'inhabitant_id' => 'required|exists:inhabitants,id',
        ]);

        $program = Program::findOrFail($validated['program_id']);
        $inhabitant = Inhabitant::findOrFail($validated['inhabitant_id']);

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $inhabitant->barangay_id !== Auth::user()->barangay_id) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $isEligible = $program->isInhabitantEligible($inhabitant);
        $benefitAmount = $program->calculateBenefitAmount($inhabitant);
        
        // Check if already registered
        $alreadyRegistered = ProgramBeneficiary::where('program_id', $program->id)
                                             ->where('inhabitant_id', $inhabitant->id)
                                             ->exists();

        return response()->json([
            'eligible' => $isEligible,
            'benefit_amount' => $benefitAmount,
            'already_registered' => $alreadyRegistered,
            'criteria' => $program->eligibility_criteria,
            'required_documents' => $program->required_documents,
        ]);
    }

    /**
     * Export beneficiaries list.
     */
    public function export(Request $request)
    {
        Gate::authorize('beneficiaries.export');

        $format = $request->get('format', 'excel');
        
        // TODO: Implement export functionality
        // This would typically use Laravel Excel or similar
        
        return redirect()->back()
                        ->with('info', 'Export functionality will be implemented soon.');
    }

    /**
     * Bulk approve beneficiaries.
     */
    public function bulkApprove(Request $request)
    {
        Gate::authorize('beneficiaries.approve');

        $validated = $request->validate([
            'beneficiary_ids' => 'required|array',
            'beneficiary_ids.*' => 'exists:program_beneficiaries,id',
            'approval_notes' => 'nullable|string',
        ]);

        $beneficiaries = ProgramBeneficiary::whereIn('id', $validated['beneficiary_ids'])
                                         ->where('status', 'registered');

        // Apply barangay scope for non-admin users
        if (!Auth::user()->hasPermissionTo('barangay.manage_all')) {
            $beneficiaries->where('barangay_id', Auth::user()->barangay_id);
        }

        $count = 0;
        foreach ($beneficiaries->get() as $beneficiary) {
            $beneficiary->approve(Auth::user(), $validated['approval_notes']);
            $count++;
        }

        return redirect()->back()
                        ->with('success', "Successfully approved {$count} beneficiaries.");
    }
}
