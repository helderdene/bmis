<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Inhabitant;
use App\Models\Household;
use App\Models\Program;
use App\Models\ProgramBeneficiary;
use App\Models\User;
use App\Models\Barangay;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CustomReportExport;
use App\Services\KMLService;

class CustomReportController extends Controller
{
    /**
     * Display the custom report builder interface.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get available fields for the report builder
        $availableFields = $this->getAvailableFields();
        
        // Get saved report templates for the user
        $savedTemplates = $this->getSavedTemplates($user);
        
        return view('reports.custom-builder', [
            'availableFields' => $availableFields,
            'savedTemplates' => $savedTemplates,
            'user' => $user
        ]);
    }

    /**
     * Generate a custom report based on user selections.
     */
    public function generate(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'fields' => 'required|array|min:1',
            'fields.*' => 'string|in:' . implode(',', array_keys($this->getAvailableFields())),
            'filters' => 'nullable|array',
            'group_by' => 'nullable|string',
            'sort_by' => 'nullable|string',
            'sort_direction' => 'nullable|in:asc,desc',
            'export_format' => 'nullable|in:html,pdf,excel,csv',
            'save_template' => 'nullable|boolean',
            'template_name' => 'nullable|string|max:255'
        ]);

        // Build the query based on user selections
        $query = $this->buildCustomQuery($validated, $user);
        
        // Get the results
        $results = $query->get();
        
        // Prepare data for display
        $reportData = [
            'title' => 'Custom Report',
            'generated_at' => Carbon::now(),
            'generated_by' => $user->name,
            'scope' => $user->hasRole(['super_admin', 'admin']) ? 'System Wide' : 'Barangay Scoped',
            'fields' => $validated['fields'],
            'filters' => $validated['filters'] ?? [],
            'results' => $results,
            'total_records' => $results->count(),
            'field_labels' => $this->getFieldLabels($validated['fields'])
        ];

        // Save template if requested
        if ($validated['save_template'] ?? false) {
            $this->saveReportTemplate($user, $validated);
        }

        // Handle export requests
        if (isset($validated['export_format']) && $validated['export_format'] !== 'html') {
            return $this->exportCustomReport($reportData, $validated['export_format']);
        }

        return view('reports.custom-result', compact('reportData'));
    }

    /**
     * Get available fields for the report builder.
     */
    private function getAvailableFields()
    {
        return [
            // Basic Information
            'first_name' => 'First Name',
            'middle_name' => 'Middle Name', 
            'last_name' => 'Last Name',
            'suffix' => 'Suffix',
            'birth_date' => 'Birth Date',
            'age' => 'Age',
            'gender' => 'Gender',
            'civil_status' => 'Civil Status',
            'nationality' => 'Nationality',
            'religion' => 'Religion',
            'ethnicity' => 'Ethnicity',
            
            // Contact Information
            'mobile_number' => 'Mobile Number',
            'email' => 'Email',
            'address_line_1' => 'Address Line 1',
            'address_line_2' => 'Address Line 2',
            'zone' => 'Zone/Purok',
            'barangay_name' => 'Barangay',
            
            // Education & Employment
            'education_level' => 'Education Level',
            'occupation' => 'Occupation',
            'monthly_income' => 'Monthly Income',
            'employment_status' => 'Employment Status',
            
            // Health & Social
            'is_pwd' => 'Person with Disability',
            'pwd_type' => 'Disability Type',
            'is_senior' => 'Senior Citizen',
            'is_4ps' => '4Ps Member',
            'is_ip' => 'Indigenous Person',
            'is_solo_parent' => 'Solo Parent',
            
            // Civic Information
            'registered_voter' => 'Registered Voter',
            'resident_voter' => 'Resident Voter',
            'last_voted_year' => 'Last Voted Year',
            'voter_id_number' => 'Voter ID Number',
            
            // Household Information
            'household_type' => 'Household Type',
            'household_income' => 'Household Income',
            'household_members' => 'Household Members Count',
            
            // System Information
            'status' => 'Status',
            'created_at' => 'Registration Date',
            'updated_at' => 'Last Updated'
        ];
    }

    /**
     * Get field labels for display.
     */
    private function getFieldLabels($selectedFields)
    {
        $availableFields = $this->getAvailableFields();
        $labels = [];
        
        foreach ($selectedFields as $field) {
            $labels[$field] = $availableFields[$field] ?? $field;
        }
        
        return $labels;
    }

    /**
     * Build custom query based on user selections.
     */
    private function buildCustomQuery($validated, $user)
    {
        $fields = $validated['fields'];
        $filters = $validated['filters'] ?? [];
        
        // Start with base query
        $query = Inhabitant::select();
        
        // Add selected fields to select
        $selectFields = [];
        $joinHousehold = false;
        $joinBarangay = false;
        $hasAge = in_array('age', $fields);
        $hasBirthDate = in_array('birth_date', $fields);
        
        foreach ($fields as $field) {
            switch ($field) {
                case 'barangay_name':
                    $selectFields[] = 'barangays.name as barangay_name';
                    $joinBarangay = true;
                    break;
                case 'age':
                    // Age is calculated from birth_date - we'll add this in a separate step
                    break;
                case 'birth_date':
                    // We'll handle this along with age if needed
                    break;
                case 'household_type':
                case 'household_income':
                case 'household_members':
                    $selectFields[] = match($field) {
                        'household_type' => 'households.household_type',
                        'household_income' => 'households.income_bracket as household_income',
                        'household_members' => 'households.member_count as household_members'
                    };
                    $joinHousehold = true;
                    break;
                default:
                    $selectFields[] = "inhabitants.$field";
                    break;
            }
        }
        
        // Handle birth_date and age fields
        if ($hasBirthDate || $hasAge) {
            $selectFields[] = 'inhabitants.birth_date';
        }
        if ($hasAge) {
            $selectFields[] = 'TIMESTAMPDIFF(YEAR, inhabitants.birth_date, CURDATE()) as age';
        }
        
        if (!empty($selectFields)) {
            $query->selectRaw(implode(', ', $selectFields));
        }

        // Add necessary joins
        if ($joinBarangay) {
            $query->join('barangays', 'inhabitants.barangay_id', '=', 'barangays.id');
        }
        
        if ($joinHousehold) {
            $query->leftJoin('households', 'inhabitants.household_id', '=', 'households.id');
        }

        // Apply barangay restrictions for non-admin users
        if (!$user->hasRole(['super_admin', 'admin'])) {
            $accessibleBarangays = $user->getAccessibleBarangayCodes();
            if (!empty($accessibleBarangays)) {
                if ($joinBarangay) {
                    $query->whereIn('barangays.code', $accessibleBarangays);
                } else {
                    $query->whereIn('inhabitants.barangay_id', function($subquery) use ($accessibleBarangays) {
                        $subquery->select('id')
                            ->from('barangays')
                            ->whereIn('code', $accessibleBarangays);
                    });
                }
            }
        }

        // Apply filters
        $this->applyFilters($query, $filters);

        // Apply grouping
        if (!empty($validated['group_by'])) {
            $query->groupBy($validated['group_by']);
        }

        // Apply sorting
        $sortBy = $validated['sort_by'] ?? 'inhabitants.created_at';
        $sortDirection = $validated['sort_direction'] ?? 'desc';
        $query->orderBy($sortBy, $sortDirection);

        return $query;
    }

    /**
     * Apply filters to the query.
     */
    private function applyFilters($query, $filters)
    {
        foreach ($filters as $filter) {
            if (empty($filter['field']) || empty($filter['operator'])) {
                continue;
            }

            $field = $filter['field'];
            $operator = $filter['operator'];
            $value = $filter['value'] ?? null;

            // Handle special computed fields
            if ($field === 'age') {
                $this->applyAgeFilter($query, $operator, $value, $filter);
                continue;
            }

            // Handle different field types
            switch ($operator) {
                case 'equals':
                    $query->where($field, '=', $value);
                    break;
                case 'not_equals':
                    $query->where($field, '!=', $value);
                    break;
                case 'contains':
                    $query->where($field, 'LIKE', "%$value%");
                    break;
                case 'starts_with':
                    $query->where($field, 'LIKE', "$value%");
                    break;
                case 'ends_with':
                    $query->where($field, 'LIKE', "%$value");
                    break;
                case 'greater_than':
                    $query->where($field, '>', $value);
                    break;
                case 'greater_than_or_equal':
                    $query->where($field, '>=', $value);
                    break;
                case 'less_than':
                    $query->where($field, '<', $value);
                    break;
                case 'less_than_or_equal':
                    $query->where($field, '<=', $value);
                    break;
                case 'between':
                    if (isset($filter['value_from']) && isset($filter['value_to'])) {
                        $query->whereBetween($field, [$filter['value_from'], $filter['value_to']]);
                    }
                    break;
                case 'is_null':
                    $query->whereNull($field);
                    break;
                case 'is_not_null':
                    $query->whereNotNull($field);
                    break;
                case 'in':
                    if (is_array($value)) {
                        $query->whereIn($field, $value);
                    }
                    break;
            }
        }
    }

    /**
     * Apply age-specific filters using TIMESTAMPDIFF.
     */
    private function applyAgeFilter($query, $operator, $value, $filter)
    {
        $ageExpression = 'TIMESTAMPDIFF(YEAR, inhabitants.birth_date, CURDATE())';
        
        switch ($operator) {
            case 'equals':
                $query->whereRaw("$ageExpression = ?", [$value]);
                break;
            case 'not_equals':
                $query->whereRaw("$ageExpression != ?", [$value]);
                break;
            case 'greater_than':
                $query->whereRaw("$ageExpression > ?", [$value]);
                break;
            case 'greater_than_or_equal':
                $query->whereRaw("$ageExpression >= ?", [$value]);
                break;
            case 'less_than':
                $query->whereRaw("$ageExpression < ?", [$value]);
                break;
            case 'less_than_or_equal':
                $query->whereRaw("$ageExpression <= ?", [$value]);
                break;
            case 'between':
                if (isset($filter['value_from']) && isset($filter['value_to'])) {
                    $query->whereRaw("$ageExpression BETWEEN ? AND ?", [$filter['value_from'], $filter['value_to']]);
                }
                break;
            case 'is_null':
                $query->whereNull('inhabitants.birth_date');
                break;
            case 'is_not_null':
                $query->whereNotNull('inhabitants.birth_date');
                break;
        }
    }

    /**
     * Get saved report templates for a user.
     */
    private function getSavedTemplates($user)
    {
        // For now, we'll store templates in user preferences
        // In a production system, you might want a dedicated table
        $preferences = $user->preferences ?? [];
        return $preferences['report_templates'] ?? [];
    }

    /**
     * Save a report template.
     */
    private function saveReportTemplate($user, $validated)
    {
        $templateName = $validated['template_name'] ?? 'Untitled Template';
        
        $template = [
            'name' => $templateName,
            'fields' => $validated['fields'],
            'filters' => $validated['filters'] ?? [],
            'group_by' => $validated['group_by'] ?? null,
            'sort_by' => $validated['sort_by'] ?? null,
            'sort_direction' => $validated['sort_direction'] ?? 'asc',
            'created_at' => Carbon::now()->toISOString()
        ];

        $preferences = $user->preferences ?? [];
        $templates = $preferences['report_templates'] ?? [];
        
        // Add or update template
        $templates[$templateName] = $template;
        $preferences['report_templates'] = $templates;
        
        $user->update(['preferences' => $preferences]);
    }

    /**
     * Export custom report in different formats.
     */
    private function exportCustomReport($reportData, $format)
    {
        $filename = 'custom_report_' . Carbon::now()->format('Y_m_d_H_i_s');

        switch ($format) {
            case 'pdf':
                $pdf = Pdf::loadView('reports.pdf.custom-report', compact('reportData'));
                return $pdf->download("$filename.pdf");

            case 'excel':
                return Excel::download(new CustomReportExport($reportData), "$filename.xlsx");

            case 'csv':
                return Excel::download(new CustomReportExport($reportData), "$filename.csv");

            case 'kml':
                return $this->exportCustomReportKML($reportData, $filename);

            default:
                return response()->json(['error' => 'Invalid export format'], 400);
        }
    }

    /**
     * Export custom report as KML format for geographical data.
     */
    private function exportCustomReportKML($reportData, $filename)
    {
        $kmlService = new KMLService();
        
        // Check if data contains geographical information
        $hasGeographicalData = $reportData['data']->contains(function ($item) {
            return isset($item['household_latitude']) && isset($item['household_longitude']) ||
                   isset($item['latitude']) && isset($item['longitude']);
        });
        
        if (!$hasGeographicalData) {
            return response()->json([
                'error' => 'No geographical data available for KML export. Please include household or coordinate fields.'
            ], 400);
        }
        
        $options = [
            'title' => $reportData['title'] ?? 'Custom Report',
            'description' => 'Custom report exported from BMIS on ' . Carbon::now()->format('Y-m-d H:i:s')
        ];
        
        // Generate KML content
        $kmlContent = $kmlService->generateInhabitantKML($reportData['data'], $options);
        
        return $kmlService->createKMLResponse($kmlContent, $filename);
    }

    /**
     * Load a saved template.
     */
    public function loadTemplate(Request $request, $templateName)
    {
        $user = Auth::user();
        $preferences = $user->preferences ?? [];
        $templates = $preferences['report_templates'] ?? [];

        if (!isset($templates[$templateName])) {
            return response()->json(['error' => 'Template not found'], 404);
        }

        return response()->json($templates[$templateName]);
    }

    /**
     * Delete a saved template.
     */
    public function deleteTemplate(Request $request, $templateName)
    {
        $user = Auth::user();
        $preferences = $user->preferences ?? [];
        $templates = $preferences['report_templates'] ?? [];

        if (isset($templates[$templateName])) {
            unset($templates[$templateName]);
            $preferences['report_templates'] = $templates;
            $user->update(['preferences' => $preferences]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Get available filter operators for a field type.
     */
    public function getFilterOperators(Request $request)
    {
        $fieldType = $request->get('field_type', 'string');
        
        $operators = [
            'string' => [
                'equals' => 'Equals',
                'not_equals' => 'Not Equals',
                'contains' => 'Contains',
                'starts_with' => 'Starts With',
                'ends_with' => 'Ends With',
                'is_null' => 'Is Empty',
                'is_not_null' => 'Is Not Empty'
            ],
            'number' => [
                'equals' => 'Equals',
                'not_equals' => 'Not Equals', 
                'greater_than' => 'Greater Than',
                'greater_than_or_equal' => 'Greater Than or Equal',
                'less_than' => 'Less Than',
                'less_than_or_equal' => 'Less Than or Equal',
                'between' => 'Between',
                'is_null' => 'Is Empty',
                'is_not_null' => 'Is Not Empty'
            ],
            'date' => [
                'equals' => 'On Date',
                'not_equals' => 'Not On Date',
                'greater_than' => 'After',
                'greater_than_or_equal' => 'On or After',
                'less_than' => 'Before',
                'less_than_or_equal' => 'On or Before',
                'between' => 'Between Dates',
                'is_null' => 'Is Empty',
                'is_not_null' => 'Is Not Empty'
            ],
            'boolean' => [
                'equals' => 'Is',
                'not_equals' => 'Is Not'
            ],
            'select' => [
                'equals' => 'Equals',
                'not_equals' => 'Not Equals',
                'in' => 'Is One Of',
                'is_null' => 'Is Empty',
                'is_not_null' => 'Is Not Empty'
            ]
        ];

        return response()->json($operators[$fieldType] ?? $operators['string']);
    }

    /**
     * Preview report data (limited results for quick feedback).
     */
    public function preview(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'fields' => 'required|array|min:1',
            'fields.*' => 'string',
            'filters' => 'nullable|array'
        ]);

        // Build query and limit to 10 results for preview
        $query = $this->buildCustomQuery($validated, $user);
        $results = $query->limit(10)->get();

        return response()->json([
            'success' => true,
            'results' => $results,
            'total_preview' => $results->count(),
            'field_labels' => $this->getFieldLabels($validated['fields'])
        ]);
    }
}
