<?php

namespace App\Http\Controllers;

use App\Models\BenefitDistribution;
use App\Models\ProgramBeneficiary;
use App\Models\Program;
use App\Models\Barangay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

class DistributionController extends Controller
{
    /**
     * Display a listing of benefit distributions.
     */
    public function index(Request $request)
    {
        Gate::authorize('distributions.view');

        $query = BenefitDistribution::with([
                    'program', 
                    'inhabitant', 
                    'barangay', 
                    'programBeneficiary.program',
                    'programBeneficiary.inhabitant',
                    'distributedBy', 
                    'verifiedBy',
                    'recordedBy'
                ])
                ->orderBy('created_at', 'desc');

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

        if ($request->filled('distribution_batch')) {
            $query->where('distribution_batch', $request->distribution_batch);
        }

        if ($request->filled('verified')) {
            $query->where('verified', $request->boolean('verified'));
        }

        if ($request->filled('has_issues')) {
            $query->where('has_issues', $request->boolean('has_issues'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('distributed_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('distributed_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $query->whereHas('inhabitant', function ($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request->search . '%')
                  ->orWhere('last_name', 'like', '%' . $request->search . '%')
                  ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%' . $request->search . '%']);
            });
        }

        $distributions = $query->paginate(15);

        // Get filter options
        $programs = Program::select('id', 'name')->get();
        $barangays = Auth::user()->hasPermissionTo('barangay.manage_all') 
                    ? Barangay::orderBy('name')->get() 
                    : collect();

        // Get unique distribution batches
        $batches = BenefitDistribution::whereNotNull('distribution_batch')
                                    ->distinct()
                                    ->pluck('distribution_batch')
                                    ->sort();

        return view('distributions.index', compact('distributions', 'programs', 'barangays', 'batches'));
    }

    /**
     * Show the form for creating a new distribution.
     */
    public function create(Request $request)
    {
        Gate::authorize('distributions.create');

        $beneficiaryId = $request->get('beneficiary_id');
        $programId = $request->get('program_id');

        // Get approved beneficiaries for distribution (excluding those already scheduled)
        $beneficiariesQuery = ProgramBeneficiary::with(['program', 'inhabitant', 'barangay'])
                                               ->where('status', 'approved')
                                               ->where('eligibility_verified', true)
                                               ->whereDoesntHave('distributions', function ($query) {
                                                   $query->whereIn('status', ['scheduled', 'distributed', 'received']);
                                               });

        // Apply barangay scope for non-admin users
        if (!Auth::user()->hasPermissionTo('barangay.manage_all')) {
            $userBarangay = Auth::user()->barangay;
            if ($userBarangay) {
                $beneficiariesQuery->where('barangay_id', $userBarangay->id);
            } else {
                // If user has no barangay assigned, return empty collection
                $beneficiariesQuery->whereRaw('1 = 0');
            }
        }

        if ($programId) {
            $beneficiariesQuery->where('program_id', $programId);
        }

        if ($beneficiaryId) {
            $beneficiariesQuery->where('id', $beneficiaryId);
        }

        $beneficiaries = $beneficiariesQuery->get();
        $programs = Program::active()->select('id', 'name')->get();

        return view('distributions.create', compact('beneficiaries', 'programs', 'beneficiaryId'));
    }

    /**
     * Store a newly created distribution.
     */
        public function store(Request $request)
    {
        Gate::authorize('distributions.create');

        $validated = $request->validate([
            'beneficiaries' => 'required|array|min:1',
            'beneficiaries.*' => 'exists:program_beneficiaries,id',
            'distribution_method' => 'required|in:cash,check,bank_transfer,mobile_wallet,goods,voucher,service,other',
            'scheduled_date' => 'required|date',
            'distribution_location' => 'required|string|max:255',
            'distribution_batch' => 'nullable|string|max:100',
            'amount' => 'nullable|numeric|min:0',
            'benefit_description' => 'sometimes|nullable|string',
            'notes' => 'sometimes|nullable|string',
        ]);

        $beneficiaries = ProgramBeneficiary::with(['program', 'inhabitant'])
                                          ->whereIn('id', $validated['beneficiaries'])
                                          ->where('status', 'approved')
                                          ->where('eligibility_verified', true)
                                          ->get();

        // Apply barangay scope for non-admin users
        if (!Auth::user()->hasPermissionTo('barangay.manage_all')) {
            $userBarangay = Auth::user()->barangay;
            if ($userBarangay) {
                $beneficiaries = $beneficiaries->where('barangay_id', $userBarangay->id);
            } else {
                $beneficiaries = collect(); // Return empty collection if no barangay assigned
            }
        }

        if ($beneficiaries->isEmpty()) {
            return redirect()->back()
                            ->withErrors(['beneficiaries' => 'No valid beneficiaries selected.'])
                            ->withInput();
        }

        // Check budget constraints for each program
        $budgetErrors = [];
        $programAmounts = [];
        
        foreach ($beneficiaries as $beneficiary) {
            $distributionAmount = $validated['amount'] ?? $beneficiary->calculated_benefit_amount;
            $programId = $beneficiary->program_id;
            
            if (!isset($programAmounts[$programId])) {
                $programAmounts[$programId] = [
                    'program' => $beneficiary->program,
                    'total_amount' => 0,
                    'count' => 0
                ];
            }
            
            $programAmounts[$programId]['total_amount'] += $distributionAmount;
            $programAmounts[$programId]['count']++;
        }
        
        // Validate budget for each program
        foreach ($programAmounts as $programId => $data) {
            $program = $data['program'];
            $totalAmount = $data['total_amount'];
            
            if ($program->total_budget && !$program->hasSufficientBudget($totalAmount)) {
                $remaining = $program->remaining_budget;
                $budgetErrors[] = "Program '{$program->name}' has insufficient budget. " .
                    "Requested: ₱" . number_format($totalAmount, 2) . ", " .
                    "Remaining: ₱" . number_format($remaining, 2);
            }
        }
        
        if (!empty($budgetErrors)) {
            return redirect()->back()
                            ->withErrors(['budget' => $budgetErrors])
                            ->withInput();
        }

        // Generate batch ID if not provided
        $batchId = $validated['distribution_batch'] ?: BenefitDistribution::generateBatchId();

        DB::transaction(function () use ($validated, $beneficiaries, $batchId) {
            foreach ($beneficiaries as $beneficiary) {
                // Use the form amount if provided, otherwise use the calculated benefit amount
                $distributionAmount = $validated['amount'] ?? $beneficiary->calculated_benefit_amount;
                
                BenefitDistribution::create([
                    'program_beneficiary_id' => $beneficiary->id,
                    'program_id' => $beneficiary->program_id,
                    'inhabitant_id' => $beneficiary->inhabitant_id,
                    'barangay_id' => $beneficiary->barangay_id,
                    'distribution_batch' => $batchId,
                    'scheduled_date' => $validated['scheduled_date'],
                    'status' => 'scheduled',
                    'distributed_amount' => $distributionAmount,
                    'benefit_description' => $validated['benefit_description'] ?? $beneficiary->program->benefit_description,
                    'distribution_method' => $validated['distribution_method'],
                    'distribution_location' => $validated['distribution_location'],
                    'distribution_reference' => BenefitDistribution::generateReferenceNumber(),
                    'recorded_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                    'notes' => $validated['notes'] ?? null,
                ]);
            }
        });

        return redirect()->route('distributions.index')
                        ->with('success', "Distribution scheduled for {$beneficiaries->count()} beneficiaries (Batch: {$batchId}).");
    }

    /**
     * Display the specified distribution.
     */
    public function show(BenefitDistribution $distribution)
    {
        Gate::authorize('distributions.view');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $distribution->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only view distributions from your barangay.');
        }

        $distribution->load([
            'program',
            'programBeneficiary',
            'inhabitant',
            'barangay',
            'distributedBy',
            'recordedBy',
            'verifiedBy',
            'qualityCheckedBy'
        ]);

        return view('distributions.show', compact('distribution'));
    }

    /**
     * Mark distribution as distributed.
     */
    public function markDistributed(Request $request, BenefitDistribution $distribution)
    {
        Gate::authorize('distributions.mark_distributed');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $distribution->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only mark distributions from your barangay.');
        }

        if ($distribution->status !== 'scheduled') {
            return redirect()->back()
                            ->with('error', 'Only scheduled distributions can be marked as distributed.');
        }

        $validated = $request->validate([
            'distributed_amount' => 'nullable|numeric|min:0',
            'distribution_reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        // Use provided amount or fall back to the scheduled amount
        $distributedAmount = $validated['distributed_amount'] ?? $distribution->distributed_amount;

        $distribution->markDistributed(Auth::user(), [
            'distributed_amount' => $distributedAmount,
            'distribution_reference' => $validated['distribution_reference'] ?? $distribution->distribution_reference,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Determine where to redirect based on the referer
        $referer = $request->header('referer');
        if ($referer && str_contains($referer, route('distributions.index'))) {
            return redirect()->route('distributions.index')
                            ->with('success', 'Distribution marked as distributed successfully.');
        }
        
        return redirect()->route('distributions.show', $distribution)
                        ->with('success', 'Distribution marked as distributed successfully.');
    }

    /**
     * Mark distribution as received.
     */
    public function markReceived(Request $request, BenefitDistribution $distribution)
    {
        Gate::authorize('distributions.mark_received');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $distribution->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only mark distributions from your barangay.');
        }

        if ($distribution->status !== 'distributed') {
            return redirect()->back()
                            ->with('error', 'Only distributed benefits can be marked as received.');
        }

        $validated = $request->validate([
            'receiver_name' => 'nullable|string|max:255',
            'receiver_relationship' => 'nullable|string|max:100',
            'receiver_id_type' => 'nullable|string|max:50',
            'receiver_id_number' => 'nullable|string|max:100',
            'receiving_notes' => 'nullable|string',
        ]);

        $distribution->markReceived(Auth::user(), $validated);

        // Determine where to redirect based on the referer
        $referer = $request->header('referer');
        if ($referer && str_contains($referer, route('distributions.index'))) {
            return redirect()->route('distributions.index')
                            ->with('success', 'Distribution marked as received successfully.');
        }

        return redirect()->route('distributions.show', $distribution)
                        ->with('success', 'Distribution marked as received successfully.');
    }

    /**
     * Verify the distribution.
     */
    public function verify(Request $request, BenefitDistribution $distribution)
    {
        Gate::authorize('distributions.verify');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $distribution->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only verify distributions from your barangay.');
        }

        if (!$distribution->canBeVerified()) {
            return redirect()->back()
                            ->with('error', 'This distribution cannot be verified at this time.');
        }

        $validated = $request->validate([
            'verification_notes' => 'nullable|string',
            'verification_evidence' => 'nullable|array',
        ]);

        $distribution->verify(Auth::user(), $validated);

        // Determine where to redirect based on the referer
        $referer = $request->header('referer');
        if ($referer && str_contains($referer, route('distributions.index'))) {
            return redirect()->route('distributions.index')
                            ->with('success', 'Distribution verified successfully.');
        }

        return redirect()->route('distributions.show', $distribution)
                        ->with('success', 'Distribution verified successfully.');
    }

    /**
     * Complete the distribution.
     */
    public function complete(Request $request, BenefitDistribution $distribution)
    {
        Gate::authorize('distributions.verify');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $distribution->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only complete distributions from your barangay.');
        }

        if (!$distribution->canBeCompleted()) {
            return redirect()->back()
                            ->with('error', 'This distribution cannot be completed at this time.');
        }

        $validated = $request->validate([
            'completion_notes' => 'sometimes|nullable|string',
        ]);

        $distribution->complete(Auth::user(), $validated['completion_notes'] ?? null);

        // Determine where to redirect based on the referer
        $referer = $request->header('referer');
        if ($referer && str_contains($referer, route('distributions.index'))) {
            return redirect()->route('distributions.index')
                            ->with('success', 'Distribution completed successfully.');
        }

        return redirect()->route('distributions.show', $distribution)
                        ->with('success', 'Distribution completed successfully.');
    }

    /**
     * Cancel the distribution.
     */
    public function cancel(Request $request, BenefitDistribution $distribution)
    {
        Gate::authorize('distributions.create');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $distribution->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only cancel distributions from your barangay.');
        }

        if (in_array($distribution->status, ['completed', 'cancelled'])) {
            return redirect()->back()
                            ->with('error', 'This distribution cannot be cancelled.');
        }

        $validated = $request->validate([
            'cancellation_reason' => 'required|string',
        ]);

        $distribution->cancel(Auth::user(), $validated['cancellation_reason']);

        return redirect()->route('distributions.show', $distribution)
                        ->with('success', 'Distribution cancelled.');
    }

    /**
     * Report issues with the distribution.
     */
    public function reportIssues(Request $request, BenefitDistribution $distribution)
    {
        Gate::authorize('distributions.view');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $distribution->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only report issues for distributions from your barangay.');
        }

        $validated = $request->validate([
            'issues' => 'required|array',
            'issues.*' => 'string',
            'issue_notes' => 'nullable|string',
        ]);

        $distribution->reportIssues(Auth::user(), $validated['issues'], $validated['issue_notes']);

        return redirect()->route('distributions.show', $distribution)
                        ->with('success', 'Issues reported successfully.');
    }

    /**
     * Resolve reported issues.
     */
    public function resolveIssues(Request $request, BenefitDistribution $distribution)
    {
        Gate::authorize('distributions.verify');

        // Check barangay access
        if (!Auth::user()->hasPermissionTo('barangay.manage_all') && 
            $distribution->barangay_id !== Auth::user()->barangay_id) {
            abort(403, 'You can only resolve issues for distributions from your barangay.');
        }

        if (!$distribution->has_issues) {
            return redirect()->back()
                            ->with('error', 'This distribution has no reported issues.');
        }

        $validated = $request->validate([
            'resolution_notes' => 'required|string',
        ]);

        $distribution->resolveIssues(Auth::user(), $validated['resolution_notes']);

        return redirect()->route('distributions.show', $distribution)
                        ->with('success', 'Issues resolved successfully.');
    }

    /**
     * Show batch distribution management.
     */
    public function batch(Request $request, $batchId)
    {
        Gate::authorize('distributions.manage_batch');

        $query = BenefitDistribution::with([
                    'program', 
                    'inhabitant', 
                    'barangay', 
                    'distributedBy', 
                    'verifiedBy'
                ])
                ->where('distribution_batch', $batchId);

        // Apply barangay scope for non-admin users
        if (!Auth::user()->hasPermissionTo('barangay.manage_all')) {
            $query->where('barangay_id', Auth::user()->barangay_id);
        }

        $distributions = $query->get();

        if ($distributions->isEmpty()) {
            abort(404, 'Batch not found or no access.');
        }

        // Calculate batch statistics
        $stats = [
            'total' => $distributions->count(),
            'scheduled' => $distributions->where('status', 'scheduled')->count(),
            'distributed' => $distributions->where('status', 'distributed')->count(),
            'received' => $distributions->where('status', 'received')->count(),
            'verified' => $distributions->where('verified', true)->count(),
            'completed' => $distributions->where('status', 'completed')->count(),
            'with_issues' => $distributions->where('has_issues', true)->count(),
            'total_amount' => $distributions->sum('distributed_amount'),
        ];

        return view('distributions.batch', compact('distributions', 'batchId', 'stats'));
    }

    /**
     * Bulk operations on distributions.
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:mark_distributed,mark_received,verify,complete,cancel',
            'distribution_ids' => 'required|array',
            'distribution_ids.*' => 'exists:benefit_distributions,id',
            'notes' => 'nullable|string',
        ]);

        $distributions = BenefitDistribution::whereIn('id', $validated['distribution_ids']);

        // Apply barangay scope for non-admin users
        if (!Auth::user()->hasPermissionTo('barangay.manage_all')) {
            $distributions->where('barangay_id', Auth::user()->barangay_id);
        }

        $count = 0;
        $action = $validated['action'];

        foreach ($distributions->get() as $distribution) {
            try {
                switch ($action) {
                    case 'mark_distributed':
                        if (Gate::allows('distributions.mark_distributed') && $distribution->status === 'scheduled') {
                            $distribution->markDistributed(Auth::user(), ['notes' => $validated['notes']]);
                            $count++;
                        }
                        break;
                    case 'mark_received':
                        if (Gate::allows('distributions.mark_received') && $distribution->status === 'distributed') {
                            $distribution->markReceived(Auth::user(), ['receiving_notes' => $validated['notes']]);
                            $count++;
                        }
                        break;
                    case 'verify':
                        if (Gate::allows('distributions.verify') && $distribution->canBeVerified()) {
                            $distribution->verify(Auth::user(), ['verification_notes' => $validated['notes']]);
                            $count++;
                        }
                        break;
                    case 'complete':
                        if (Gate::allows('distributions.verify') && $distribution->canBeCompleted()) {
                            $distribution->complete(Auth::user(), $validated['notes']);
                            $count++;
                        }
                        break;
                    case 'cancel':
                        if (Gate::allows('distributions.create') && !in_array($distribution->status, ['completed', 'cancelled'])) {
                            $distribution->cancel(Auth::user(), $validated['notes'] ?: 'Bulk cancellation');
                            $count++;
                        }
                        break;
                }
            } catch (\Exception $e) {
                // Log error but continue with other distributions
                \Illuminate\Support\Facades\Log::error("Bulk action failed for distribution {$distribution->id}: " . $e->getMessage());
            }
        }

        $actionText = str_replace('_', ' ', $action);
        return redirect()->back()
                        ->with('success', "Successfully performed '{$actionText}' on {$count} distributions.");
    }

    /**
     * Export distributions data.
     */
    public function export(Request $request)
    {
        Gate::authorize('distributions.export');

        $format = $request->get('format', 'excel');
        
        // TODO: Implement export functionality
        // This would typically use Laravel Excel or similar
        
        return redirect()->back()
                        ->with('info', 'Export functionality will be implemented soon.');
    }
}
