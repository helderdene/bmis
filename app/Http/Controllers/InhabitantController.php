<?php

namespace App\Http\Controllers;

use App\Http\Requests\InhabitantRequest;
use App\Models\Inhabitant;
use App\Models\Barangay;
use App\Services\FileStorageService;
use App\Services\QRCodeService;
use App\Services\InhabitantIDCardService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InhabitantsExport;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InhabitantController extends Controller
{
    protected FileStorageService $fileStorage;
    protected QRCodeService $qrCodeService;

    public function __construct(FileStorageService $fileStorage, QRCodeService $qrCodeService)
    {
        $this->fileStorage = $fileStorage;
        $this->qrCodeService = $qrCodeService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Inhabitant::with(['barangay', 'creator'])
            ->select('*')
            ->addSelect(DB::raw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) as calculated_age'));

        // Apply barangay scope based on user permissions
        if (!Auth::user()->hasRole('super_admin')) {
            // Get user's barangay ID through the relationship
            $userBarangay = Auth::user()->barangay;
            if ($userBarangay) {
                $query->byBarangay($userBarangay->id);
            } else {
                // If user has no barangay assigned, return empty results
                $query->whereRaw('1 = 0');
            }
        }

        // Apply basic filters

        if ($request->filled('barangay_id') && Auth::user()->hasRole(['admin', 'super_admin'])) {
            $query->byBarangay($request->barangay_id);
        }

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('gender')) {
            $query->byGender($request->gender);
        }

        if ($request->filled('zone')) {
            $query->byZone($request->zone);
        }

        if ($request->filled('age_min') || $request->filled('age_max')) {
            $query->byAgeRange($request->age_min, $request->age_max);
        }

        if ($request->filled('voter_status')) {
            if ($request->voter_status === 'registered') {
                $query->registeredVoters();
            }
        }

        if ($request->filled('4ps')) {
            $query->where('is_4ps', $request->boolean('4ps'));
        }

        if ($request->filled('senior')) {
            if ($request->boolean('senior')) {
                $query->seniorCitizens();
            }
        }

        if ($request->filled('pwd')) {
            $query->where('is_pwd', $request->boolean('pwd'));
        }

        // Additional advanced filters
        if ($request->filled('ethnicity')) {
            $query->byEthnicity($request->ethnicity);
        }

        if ($request->filled('religion')) {
            $query->byReligion($request->religion);
        }

        if ($request->filled('civil_status')) {
            $query->byCivilStatus($request->civil_status);
        }

        if ($request->filled('voter_status_filter')) {
            $query->byVoterStatus($request->voter_status_filter);
        }

        if ($request->filled('education')) {
            $query->byEducation($request->education);
        }

        if ($request->filled('occupation')) {
            $query->byOccupation($request->occupation);
        }

        if ($request->filled('birth_year_min') || $request->filled('birth_year_max')) {
            $query->byBirthYearRange($request->birth_year_min, $request->birth_year_max);
        }

        // Enhanced search - use advanced search if search term is provided
        if ($request->filled('search')) {
            $query->advancedSearch($request->search);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'last_name');
        $sortOrder = $request->get('sort_order', 'asc');
        
        if (in_array($sortBy, ['last_name', 'first_name', 'birth_date', 'created_at', 'calculated_age'])) {
            if ($sortBy === 'calculated_age') {
                $query->orderByRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) ' . $sortOrder);
            } else {
                $query->orderBy($sortBy, $sortOrder);
            }
        }

        $inhabitants = $query->paginate(20)->withQueryString();

        // Get filter options
        $barangays = [];
        if (Auth::user()->hasRole(['admin', 'super_admin'])) {
            $barangays = Barangay::active()->orderBy('name')->get();
        }

        // Get zones dynamically based on user's barangay scope
        $zonesQuery = Inhabitant::select('zone')
            ->whereNotNull('zone')
            ->where('zone', '!=', '');
        
        if (!Auth::user()->hasRole('super_admin')) {
            $userBarangay = Auth::user()->barangay;
            if ($userBarangay) {
                $zonesQuery->where('barangay_id', $userBarangay->id);
            }
        }
        
        $zones = $zonesQuery->distinct()->orderBy('zone')->pluck('zone');

        // Get ethnicities that exist in the system (for this barangay)
        $ethnicitiesQuery = Inhabitant::select('ethnicity')
            ->whereNotNull('ethnicity')
            ->where('ethnicity', '!=', '');
        
        if (!Auth::user()->hasRole('super_admin')) {
            $userBarangay = Auth::user()->barangay;
            if ($userBarangay) {
                $ethnicitiesQuery->where('barangay_id', $userBarangay->id);
            }
        }
        
        $existingEthnicities = $ethnicitiesQuery->distinct()->pluck('ethnicity');

        // Get religions that exist in the system (for this barangay)
        $religionsQuery = Inhabitant::select('religion')
            ->whereNotNull('religion')
            ->where('religion', '!=', '');
        
        if (!Auth::user()->hasRole('super_admin')) {
            $userBarangay = Auth::user()->barangay;
            if ($userBarangay) {
                $religionsQuery->where('barangay_id', $userBarangay->id);
            }
        }
        
        $existingReligions = $religionsQuery->distinct()->pluck('religion');

        return view('inhabitants.index', compact(
            'inhabitants', 
            'barangays', 
            'zones', 
            'existingEthnicities', 
            'existingReligions'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $barangays = [];
        
        if (Auth::user()->hasRole(['admin', 'super_admin'])) {
            $barangays = Barangay::active()->orderBy('name')->get();
        } else {
            $barangays = collect([Auth::user()->barangay]);
        }

        return view('inhabitants.create', compact('barangays'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InhabitantRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            
            
            // Set system fields
            $data['created_by'] = Auth::id();
            $data['registered_at'] = now();
            
            // Set barangay based on user permissions
            if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
                // Get the barangay ID based on user's barangay_code
                $userBarangay = Auth::user()->barangay;
                if ($userBarangay) {
                    $data['barangay_id'] = $userBarangay->id;
                } else {
                    // Throw error if user has no barangay assigned
                    throw new \Exception('User must be assigned to a barangay to create residents.');
                }
            }

            // Create the inhabitant first (we need the ID for photo storage)
            $inhabitant = Inhabitant::create($data);

            // Handle photo upload after creating inhabitant (we need the ID)
            if ($request->hasFile('photo')) {
                $photoResult = $this->fileStorage->storeResidentPhoto(
                    $request->file('photo'),
                    $inhabitant->id,
                    'profile'
                );
                if ($photoResult['success']) {
                    $inhabitant->update(['photo_path' => $photoResult['files']['original']]);
                }
            }


            // Update senior status based on age
            $inhabitant->updateSeniorStatus();

            DB::commit();

            // Handle different actions based on form submission
            $action = $request->input('action', 'save');
            
            if ($action === 'save_and_add') {
                return redirect()
                    ->route('inhabitants.create')
                    ->with('success', 'Resident profile created successfully. You can now add another resident.');
            } else {
                return redirect()
                    ->route('inhabitants.show', $inhabitant)
                    ->with('success', 'Resident profile created successfully.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Clean up uploaded photo if it exists
            if (isset($inhabitant) && $inhabitant->photo_path) {
                $this->fileStorage->deleteResidentPhotos($inhabitant->id, 'profile');
            }

            return back()
                ->withInput()
                ->with('error', 'Failed to create resident profile: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Inhabitant $inhabitant): View
    {
        $inhabitant->load(['barangay', 'creator', 'updater', 'households.activeMembers']);
        
        // Generate QR Code for this inhabitant
        $qrCode = $this->qrCodeService->generateQRCode(
            route('inhabitants.show', $inhabitant),
            $inhabitant->full_name
        );

        // Get household memberships
        $householdMemberships = $inhabitant->householdMembers()
            ->with(['household.barangay'])
            ->orderBy('date_joined', 'desc')
            ->get();

        // Get activity log
        $activities = $inhabitant->activities()
            ->with('causer')
            ->latest()
            ->take(10)
            ->get();

        return view('inhabitants.show', compact('inhabitant', 'qrCode', 'householdMemberships', 'activities'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inhabitant $inhabitant): View
    {

        $barangays = [];
        
        if (Auth::user()->hasRole(['admin', 'super_admin'])) {
            $barangays = Barangay::active()->orderBy('name')->get();
        } else {
            // For non-admin users, use their assigned barangay or the inhabitant's current barangay
            $userBarangay = Auth::user()->barangay;
            if ($userBarangay) {
                $barangays = collect([$userBarangay]);
            } else {
                // If user has no barangay, use the inhabitant's current barangay
                $barangays = collect([$inhabitant->barangay]);
            }
        }

        return view('inhabitants.edit', compact('inhabitant', 'barangays'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(InhabitantRequest $request, Inhabitant $inhabitant): RedirectResponse
    {

        try {
            DB::beginTransaction();

            $data = $request->validated();
            
            // Set system fields
            $data['updated_by'] = Auth::id();
            
            // Set barangay if user doesn't have permission to choose
            if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
                // Get the barangay ID based on user's barangay_code
                $userBarangay = Auth::user()->barangay;
                if ($userBarangay) {
                    $data['barangay_id'] = $userBarangay->id;
                } else {
                    // If user has no barangay assigned, keep the current inhabitant's barangay
                    $data['barangay_id'] = $inhabitant->barangay_id;
                }
            }

            $oldPhotoPath = $inhabitant->photo_path;

            // Handle photo upload
            if ($request->hasFile('photo')) {
                try {
                    $photoResult = $this->fileStorage->storeResidentPhoto(
                        $request->file('photo'),
                        $inhabitant->id,
                        'profile'
                    );
                    if ($photoResult['success']) {
                        $data['photo_path'] = $photoResult['files']['original'];
                    }
                } catch (\Exception $e) {
                    // Log error but don't fail the entire update
                    \Log::error('Photo upload failed: ' . $e->getMessage());
                    // Optionally add flash message
                    session()->flash('warning', 'Profile updated but photo upload failed. Please try uploading the photo again.');
                }
            }

            // Update the inhabitant
            $inhabitant->update($data);

            // Update senior status based on age
            $inhabitant->updateSeniorStatus();

            // Delete old photo if a new one was uploaded
            if ($request->hasFile('photo') && $oldPhotoPath) {
                $this->fileStorage->deleteResidentPhotos($inhabitant->id, 'profile');
            }

            DB::commit();
            

            return redirect()
                ->route('inhabitants.show', $inhabitant)
                ->with('success', 'Resident profile updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Clean up uploaded photo if it exists and update failed
            if ($request->hasFile('photo') && isset($data['photo_path'])) {
                $this->fileStorage->deleteResidentPhotos($inhabitant->id, 'profile');
            }

            return back()
                ->withInput()
                ->with('error', 'Failed to update resident profile: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inhabitant $inhabitant): RedirectResponse
    {
        try {
            // Use soft delete
            $inhabitant->delete();

            return redirect()
                ->route('inhabitants.index')
                ->with('success', 'Resident profile deleted successfully.');

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to delete resident profile: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft-deleted inhabitant.
     */
    public function restore(int $id): RedirectResponse
    {
        try {
            $inhabitant = Inhabitant::withTrashed()->findOrFail($id);
            $inhabitant->restore();

            return redirect()
                ->route('inhabitants.show', $inhabitant)
                ->with('success', 'Resident profile restored successfully.');

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to restore resident profile: ' . $e->getMessage());
        }
    }

    /**
     * Force delete an inhabitant (permanent deletion).
     */
    public function forceDestroy(int $id): RedirectResponse
    {
        try {
            $inhabitant = Inhabitant::withTrashed()->findOrFail($id);
            
            // Delete photo if exists
            if ($inhabitant->photo_path) {
                $this->fileStorage->deleteFile($inhabitant->photo_path);
            }
            
            $inhabitant->forceDelete();

            return redirect()
                ->route('inhabitants.index')
                ->with('success', 'Resident profile permanently deleted.');

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to permanently delete resident profile: ' . $e->getMessage());
        }
    }

    /**
     * Download QR Code for an inhabitant.
     */
    public function downloadQRCode(Inhabitant $inhabitant)
    {
        $qrCode = $this->qrCodeService->generateQRCode(
            route('inhabitants.show', $inhabitant),
            $inhabitant->full_name,
            'png'
        );

        $filename = "qr_code_{$inhabitant->first_name}_{$inhabitant->last_name}.png";

        return response($qrCode)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }


    /**
     * Show trashed (soft-deleted) inhabitants.
     */
    public function trashed(Request $request): View
    {
        $query = Inhabitant::onlyTrashed()
            ->with(['barangay', 'creator']);

        // Apply barangay scope based on user permissions
        if (!Auth::user()->hasRole('super_admin')) {
            $query->where('barangay_id', Auth::user()->barangay_id);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $search = $request->search;
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%");
            });
        }

        $inhabitants = $query->orderBy('deleted_at', 'desc')->paginate(20);

        return view('inhabitants.trashed', compact('inhabitants'));
    }

    /**
     * Get inhabitant data for AJAX requests.
     */
    public function search(Request $request)
    {
        $query = Inhabitant::select('id', 'first_name', 'middle_name', 'last_name', 'barangay_id')
            ->with('barangay:id,name')
            ->active();

        // Apply barangay scope
        if (!Auth::user()->hasRole('super_admin')) {
            $userBarangay = Auth::user()->barangay;
            if ($userBarangay) {
                $query->byBarangay($userBarangay->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('q')) {
            $query->searchByName($request->q);
        }

        if ($request->filled('barangay_id')) {
            $query->byBarangay($request->barangay_id);
        }

        $inhabitants = $query->limit(20)->get()->map(function ($inhabitant) {
            return [
                'id' => $inhabitant->id,
                'text' => $inhabitant->full_name,
                'barangay' => $inhabitant->barangay->name ?? '',
            ];
        });

        return response()->json(['results' => $inhabitants]);
    }

    /**
     * Export inhabitants to Excel/CSV.
     */
    public function export(Request $request): BinaryFileResponse
    {
        $filters = $request->only([
            'barangay_id', 'status', 'gender', 'zone', 'age_min', 'age_max',
            'senior', '4ps', 'pwd', 'search', 'ethnicity', 'religion', 'civil_status'
        ]);

        $format = $request->get('format', 'excel');
        $filename = 'inhabitants_' . now()->format('Y-m-d_H-i-s');
        
        // Apply user's barangay scope if not admin
        if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
            $filters['barangay_id'] = Auth::user()->barangay_id;
        }

        if ($format === 'csv') {
            return Excel::download(new InhabitantsExport($filters), $filename . '.csv', \Maatwebsite\Excel\Excel::CSV);
        }

        return Excel::download(new InhabitantsExport($filters), $filename . '.xlsx');
    }

    /**
     * Bulk restore inhabitants.
     */
    public function bulkRestore(Request $request): RedirectResponse
    {
        $request->validate([
            'inhabitant_ids' => 'required|array',
            'inhabitant_ids.*' => 'integer|exists:inhabitants,id'
        ]);

        try {
            $inhabitants = Inhabitant::withTrashed()
                ->whereIn('id', $request->inhabitant_ids);

            // Apply barangay scope
            if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
                $inhabitants->where('barangay_id', Auth::user()->barangay_id);
            }

            $count = $inhabitants->count();
            $inhabitants->restore();

            return back()->with('success', "Successfully restored {$count} inhabitants.");

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to restore inhabitants: ' . $e->getMessage());
        }
    }

    /**
     * Bulk force delete inhabitants.
     */
    public function bulkForceDestroy(Request $request): RedirectResponse
    {
        $request->validate([
            'inhabitant_ids' => 'required|array',
            'inhabitant_ids.*' => 'integer|exists:inhabitants,id'
        ]);

        try {
            $inhabitants = Inhabitant::withTrashed()
                ->whereIn('id', $request->inhabitant_ids);

            // Apply barangay scope
            if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
                $inhabitants->where('barangay_id', Auth::user()->barangay_id);
            }

            // Delete photos for each inhabitant
            foreach ($inhabitants->get() as $inhabitant) {
                if ($inhabitant->photo_path) {
                    $this->fileStorage->deleteFile($inhabitant->photo_path);
                }
            }

            $count = $inhabitants->count();
            $inhabitants->forceDelete();

            return back()->with('success', "Successfully permanently deleted {$count} inhabitants.");

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to permanently delete inhabitants: ' . $e->getMessage());
        }
    }

    /**
     * Generate ID card for a single inhabitant.
     */
    public function generateIDCard(Inhabitant $inhabitant): \Symfony\Component\HttpFoundation\StreamedResponse|\Illuminate\Http\RedirectResponse
    {
        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
            $userBarangay = Auth::user()->barangay;
            if (!$userBarangay || $inhabitant->barangay_id !== $userBarangay->id) {
                abort(403, 'Access denied to this inhabitant.');
            }
        }

        $idCardService = new InhabitantIDCardService(new QRCodeService(), new FileStorageService());
        $result = $idCardService->generateIDCard($inhabitant);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['error']);
        }

        return Storage::disk('private_documents')->download($result['file_path'], $result['filename']);
    }

    /**
     * Generate ID card as PNG image for download.
     */
    public function generateIDCardPNG(Inhabitant $inhabitant): \Symfony\Component\HttpFoundation\StreamedResponse|\Illuminate\Http\RedirectResponse
    {
        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
            $userBarangay = Auth::user()->barangay;
            if (!$userBarangay || $inhabitant->barangay_id !== $userBarangay->id) {
                abort(403, 'Access denied to this inhabitant.');
            }
        }

        $idCardService = new InhabitantIDCardService(new QRCodeService(), new FileStorageService());
        $result = $idCardService->generateIDCardPNG($inhabitant);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['error']);
        }

        return Storage::disk('private_documents')->download($result['file_path'], $result['filename']);
    }

    /**
     * Display ID card generation page.
     */
    public function idCardIndex(): View
    {
        $user = Auth::user();
        
        // Build inhabitants query with barangay scope
        $query = Inhabitant::with(['barangay'])
            ->where('status', 'active');

        if (!$user->hasRole(['admin', 'super_admin'])) {
            $query->where('barangay_id', $user->barangay_id);
        }

        $inhabitants = $query->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(20);

        // Get statistics
        $idCardService = new InhabitantIDCardService(new QRCodeService(), new FileStorageService());
        $barangayId = $user->hasRole(['admin', 'super_admin']) ? null : $user->barangay_id;
        
        $statistics = [];
        if ($barangayId) {
            $statistics = $idCardService->getIDCardStatistics($barangayId);
        } else {
            // For admin/super_admin, get overall statistics
            $statistics = [
                'total_inhabitants' => Inhabitant::where('status', 'active')->count(),
                'with_photos' => Inhabitant::where('status', 'active')->whereNotNull('photo_path')->count(),
                'seniors' => Inhabitant::where('status', 'active')->where('is_senior', true)->count(),
                'pwd' => Inhabitant::where('status', 'active')->where('is_pwd', true)->count(),
            ];
            $statistics['without_photos'] = $statistics['total_inhabitants'] - $statistics['with_photos'];
            $statistics['photo_completion_rate'] = $statistics['total_inhabitants'] > 0 
                ? round(($statistics['with_photos'] / $statistics['total_inhabitants']) * 100, 1) 
                : 0;
        }

        return view('inhabitants.id-cards', compact('inhabitants', 'statistics'));
    }

    /**
     * Generate batch ID cards.
     */
    public function generateBatchIDCards(Request $request): \Illuminate\Http\Response
    {
        $request->validate([
            'inhabitants' => 'required|array|min:1',
            'inhabitants.*' => 'exists:inhabitants,id',
            'create_combined_pdf' => 'boolean'
        ]);

        $user = Auth::user();
        $inhabitantIds = $request->input('inhabitants');
        
        // Load inhabitants with barangay scope
        $query = Inhabitant::whereIn('id', $inhabitantIds)
            ->where('status', 'active');

        if (!$user->hasRole(['admin', 'super_admin'])) {
            $query->where('barangay_id', $user->barangay_id);
        }

        $inhabitants = $query->with(['barangay'])->get();

        if ($inhabitants->isEmpty()) {
            return back()->with('error', 'No valid inhabitants found for ID card generation.');
        }

        $options = [
            'create_combined_pdf' => $request->boolean('create_combined_pdf', true)
        ];

        $idCardService = new InhabitantIDCardService(new QRCodeService(), new FileStorageService());
        $result = $idCardService->generateBatchIDCards($inhabitants->toArray(), $options);

        if (!$result['success']) {
            return back()->with('error', $result['error']);
        }

        // If combined PDF was created, download that; otherwise, redirect with success message
        if (isset($result['results']['combined_pdf']) && $result['results']['combined_pdf']['success']) {
            $combinedResult = $result['results']['combined_pdf'];
            return Storage::disk('private_documents')->download($combinedResult['file_path'], $combinedResult['filename']);
        }

        return back()->with('success', "Successfully generated {$result['successful']} ID cards. {$result['failed']} failed.");
    }

    /**
     * Verify ID card authenticity.
     */
    public function verifyIDCard(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'card_number' => 'required|string',
            'security_code' => 'required|string'
        ]);

        $idCardService = new InhabitantIDCardService(new QRCodeService(), new FileStorageService());
        $result = $idCardService->validateIDCard(
            $request->input('card_number'),
            $request->input('security_code')
        );

        return response()->json($result);
    }

    /**
     * Verify inhabitant by ID and verification code (for QR code scanning).
     */
    public function verify(Request $request, int $id): View
    {
        $code = $request->query('code');
        
        if (!$code) {
            abort(400, 'Verification code required');
        }

        $inhabitant = Inhabitant::with(['barangay'])->find($id);
        
        if (!$inhabitant) {
            abort(404, 'Inhabitant not found');
        }

        // Generate expected verification code
        $idCardService = new InhabitantIDCardService(new QRCodeService(), new FileStorageService());
        $expectedCode = $this->generateVerificationCode($inhabitant);

        $isValid = hash_equals($expectedCode, $code);

        return view('inhabitants.verify', compact('inhabitant', 'isValid', 'code'));
    }

    /**
     * Get ID card statistics.
     */
    public function idCardStatistics(): \Illuminate\Http\JsonResponse
    {
        $user = Auth::user();
        $idCardService = new InhabitantIDCardService(new QRCodeService(), new FileStorageService());

        if ($user->hasRole(['admin', 'super_admin'])) {
            // Return overall statistics for admin users
            $statistics = [
                'total_inhabitants' => Inhabitant::where('status', 'active')->count(),
                'with_photos' => Inhabitant::where('status', 'active')->whereNotNull('photo_path')->count(),
                'seniors' => Inhabitant::where('status', 'active')->where('is_senior', true)->count(),
                'pwd' => Inhabitant::where('status', 'active')->where('is_pwd', true)->count(),
            ];
            $statistics['without_photos'] = $statistics['total_inhabitants'] - $statistics['with_photos'];
            $statistics['photo_completion_rate'] = $statistics['total_inhabitants'] > 0 
                ? round(($statistics['with_photos'] / $statistics['total_inhabitants']) * 100, 1) 
                : 0;
            $statistics['ready_for_id_cards'] = $statistics['with_photos'];
        } else {
            $statistics = $idCardService->getIDCardStatistics($user->barangay_id);
        }

        return response()->json([
            'success' => true,
            'statistics' => $statistics
        ]);
    }

    /**
     * Show ID card preview for an inhabitant.
     */
    public function showIDCard(Inhabitant $inhabitant): View
    {
        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
            $userBarangay = Auth::user()->barangay;
            if (!$userBarangay || $inhabitant->barangay_id !== $userBarangay->id) {
                abort(403, 'Access denied to this inhabitant.');
            }
        }

        if (!$inhabitant->photo_path) {
            abort(400, 'Photo required for ID card preview.');
        }

        $idCardService = new InhabitantIDCardService(new QRCodeService(), new FileStorageService());
        
        // Prepare ID card data (same as PDF generation but for HTML preview)
        $cardData = $this->prepareIDCardDataForPreview($inhabitant);
        $qrCode = $this->generateIDCardQRCodeForPreview($inhabitant);
        $photo = $this->processIDCardPhotoForPreview($inhabitant);

        return view('inhabitants.id-card-preview', compact('inhabitant', 'cardData', 'qrCode', 'photo'));
    }

    /**
     * Get ID card data as JSON for AJAX preview.
     */
    public function getIDCardData(Inhabitant $inhabitant): \Illuminate\Http\JsonResponse
    {
        // Debug authentication
        \Log::info('ID Card Data Request', [
            'user_authenticated' => Auth::check(),
            'user_id' => Auth::id(),
            'inhabitant_id' => $inhabitant->id,
            'session_id' => session()->getId(),
            'csrf_token' => request()->header('X-CSRF-TOKEN'),
            'user_agent' => request()->userAgent(),
        ]);

        // Check if user is authenticated
        if (!Auth::check()) {
            \Log::warning('Unauthenticated ID card data request', [
                'inhabitant_id' => $inhabitant->id,
                'ip' => request()->ip(),
                'session_id' => session()->getId(),
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Authentication required',
                'message' => 'Please refresh the page and try again.'
            ], 401);
        }

        // Check barangay access
        if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
            $userBarangay = Auth::user()->barangay;
            if (!$userBarangay || $inhabitant->barangay_id !== $userBarangay->id) {
                abort(403, 'Access denied to this inhabitant.');
            }
        }

        if (!$inhabitant->has_valid_photo) {
            return response()->json([
                'success' => false,
                'error' => 'Photo required for ID card preview. Please upload a photo first.'
            ], 400);
        }

        try {
            $idCardService = new InhabitantIDCardService(new QRCodeService(), new FileStorageService());
            
            $cardData = $this->prepareIDCardDataForPreview($inhabitant);
            $qrCode = $this->generateIDCardQRCodeForPreview($inhabitant);
            $photo = $this->processIDCardPhotoForPreview($inhabitant);

            \Log::info('ID Card Data Generated Successfully', [
                'inhabitant_id' => $inhabitant->id,
                'has_qr_content' => !empty($qrCode['content']),
                'qr_error' => $qrCode['error'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'inhabitant' => $inhabitant->load(['barangay']),
                'cardData' => $cardData,
                'qrCode' => $qrCode,
                'photo' => $photo
            ]);
            
        } catch (\Exception $e) {
            \Log::error('ID Card Data Generation Error', [
                'inhabitant_id' => $inhabitant->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to generate ID card data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Prepare ID card data for preview (simplified version).
     */
    private function prepareIDCardDataForPreview(Inhabitant $inhabitant): array
    {
        return [
            'card_number' => $this->generateCardNumber($inhabitant),
            'full_name' => $inhabitant->full_name,
            'birth_date' => $inhabitant->birth_date?->format('M d, Y'),
            'age' => $inhabitant->age,
            'gender' => ucfirst($inhabitant->gender),
            'civil_status' => ucfirst($inhabitant->civil_status ?? 'Single'),
            'blood_type' => $inhabitant->blood_type,
            'address' => $inhabitant->address,
            'zone' => $inhabitant->zone,
            'barangay' => $inhabitant->barangay?->name,
            'mobile' => $inhabitant->formatted_mobile,
            'is_senior' => $inhabitant->is_senior,
            'is_pwd' => $inhabitant->is_pwd,
            'is_4ps' => $inhabitant->is_4ps,
            'registered_voter' => $inhabitant->registered_voter,
            'issue_date' => now()->format('M d, Y'),
            'valid_until' => now()->addYears(3)->format('M d, Y'),
            'security_code' => $this->generateSecurityCode($inhabitant),
        ];
    }

    /**
     * Generate QR code for preview.
     */
    private function generateIDCardQRCodeForPreview(Inhabitant $inhabitant): array
    {
        try {
            $verificationUrl = route('inhabitants.verify', [
                'id' => $inhabitant->id,
                'code' => $this->generateVerificationCode($inhabitant)
            ]);

            $qrData = [
                'type' => 'bmis_id_card',
                'inhabitant_id' => $inhabitant->id,
                'name' => $inhabitant->full_name,
                'verification_url' => $verificationUrl,
                'issued_at' => now()->toISOString(),
            ];

            $qrCodeService = new QRCodeService();
            
            // Try SVG first (more reliable), then convert to base64 if needed
            try {
                $qrContent = $qrCodeService->generateQRCode(
                    json_encode($qrData, JSON_UNESCAPED_SLASHES),
                    null,
                    'svg',
                    120
                );
                
                // For SVG, we'll return it as base64 encoded SVG
                $qrContentBase64 = base64_encode($qrContent);
                
            } catch (\Exception $svgException) {
                \Log::warning('SVG QR generation failed, trying PNG', [
                    'error' => $svgException->getMessage()
                ]);
                
                // Fallback to PNG
                $qrContent = $qrCodeService->generateQRCode(
                    json_encode($qrData, JSON_UNESCAPED_SLASHES),
                    null,
                    'png',
                    120
                );
                $qrContentBase64 = base64_encode($qrContent);
            }

            return [
                'content' => $qrContentBase64,
                'verification_url' => $verificationUrl
            ];
        } catch (\Exception $e) {
            \Log::error('QR code generation failed', [
                'inhabitant_id' => $inhabitant->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'content' => null,
                'error' => 'QR code generation failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Process photo for preview.
     */
    private function processIDCardPhotoForPreview(Inhabitant $inhabitant): array
    {
        try {
            if (!$inhabitant->has_valid_photo) {
                return ['has_photo' => false, 'placeholder' => true];
            }

            return [
                'has_photo' => true,
                'url' => asset('storage/photos/' . $inhabitant->photo_path),
                'placeholder' => false
            ];
        } catch (\Exception $e) {
            return ['has_photo' => false, 'placeholder' => true];
        }
    }

    /**
     * Generate card number for preview.
     */
    private function generateCardNumber(Inhabitant $inhabitant): string
    {
        $barangayCode = $inhabitant->barangay?->code ?? 'UNK';
        $year = now()->format('Y');
        $sequence = str_pad($inhabitant->id, 6, '0', STR_PAD_LEFT);
        
        return "BMIS-{$barangayCode}-{$year}-{$sequence}";
    }

    /**
     * Generate security code for preview.
     */
    private function generateSecurityCode(Inhabitant $inhabitant): string
    {
        $data = $inhabitant->id . $inhabitant->birth_date?->format('Ymd') . $inhabitant->last_name;
        return strtoupper(substr(md5($data), 0, 8));
    }

    /**
     * Generate verification code for ID card QR.
     *
     * @param Inhabitant $inhabitant
     * @return string
     */
    private function generateVerificationCode(Inhabitant $inhabitant): string
    {
        $data = $inhabitant->id . now()->format('Y') . $inhabitant->barangay_id;
        return substr(hash('sha256', $data), 0, 16);
    }
}
