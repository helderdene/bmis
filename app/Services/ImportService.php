<?php

namespace App\Services;

use App\Models\Inhabitant;
use App\Models\Barangay;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Exception;

class ImportService
{
    protected array $errors = [];
    protected array $warnings = [];
    protected int $successCount = 0;
    protected int $skippedCount = 0;
    protected int $errorCount = 0;

    /**
     * Process CSV/Excel import data for inhabitants.
     *
     * @param array $data The import data
     * @param User $user The user performing the import
     * @param array $options Import options
     * @return array Import results
     */
    public function processInhabitantImport(array $data, User $user, array $options = []): array
    {
        $this->resetCounters();
        
        $barangayId = $user->barangay_id;
        $barangay = Barangay::find($barangayId);
        
        if (!$barangay) {
            throw new Exception('User must be assigned to a barangay to import residents.');
        }

        Log::info('Starting inhabitant import', [
            'user_id' => $user->id,
            'barangay_id' => $barangayId,
            'total_records' => count($data),
            'options' => $options
        ]);

        foreach ($data as $index => $row) {
            $lineNumber = $index + 2; // Account for header row and 1-based numbering
            
            try {
                $this->processRow($row, $lineNumber, $user, $barangay, $options);
                $this->successCount++;
                
            } catch (ValidationException $e) {
                $this->addError($lineNumber, $row, 'Validation Error', $e->errors());
                $this->errorCount++;
                
            } catch (Exception $e) {
                $this->addError($lineNumber, $row, 'Processing Error', $e->getMessage());
                $this->errorCount++;
            }

            // Log progress every 100 records
            if (($index + 1) % 100 === 0) {
                Log::info("Import progress: " . ($index + 1) . " records processed");
            }
        }

        $results = [
            'success_count' => $this->successCount,
            'error_count' => $this->errorCount,
            'skipped_count' => $this->skippedCount,
            'total_processed' => $this->successCount + $this->errorCount + $this->skippedCount,
            'errors' => $this->errors,
            'warnings' => $this->warnings,
        ];

        Log::info('Inhabitant import completed', $results);

        return $results;
    }

    /**
     * Process a single row of import data.
     */
    protected function processRow(array $row, int $lineNumber, User $user, Barangay $barangay, array $options): void
    {
        // Skip empty rows
        if ($this->isEmptyRow($row)) {
            $this->skippedCount++;
            return;
        }

        // Normalize and validate the data
        $inhabitantData = $this->normalizeRowData($row);
        $this->validateRowData($inhabitantData, $lineNumber);

        // Check for duplicates if enabled
        if ($options['check_duplicates'] ?? true) {
            $this->checkForDuplicates($inhabitantData, $lineNumber, $barangay->id);
        }

        // Create the inhabitant record
        $this->createInhabitantRecord($inhabitantData, $user, $barangay);
    }

    /**
     * Normalize row data to match inhabitant model fields.
     */
    protected function normalizeRowData(array $row): array
    {
        $data = [];

        // Map common CSV column names to inhabitant fields
        $fieldMapping = [
            'first_name' => ['first_name', 'firstname', 'fname', 'given_name'],
            'middle_name' => ['middle_name', 'middlename', 'mname', 'middle_initial'],
            'last_name' => ['last_name', 'lastname', 'lname', 'surname', 'family_name'],
            'suffix' => ['suffix', 'name_suffix', 'jr_sr'],
            'birth_date' => ['birth_date', 'birthdate', 'date_of_birth', 'dob', 'birthday'],
            'gender' => ['gender', 'sex'],
            'civil_status' => ['civil_status', 'marital_status', 'status'],
            'address' => ['address', 'home_address', 'residential_address'],
            'zone' => ['zone', 'purok', 'sitio'],
            'mobile' => ['mobile', 'phone', 'contact_number', 'mobile_number'],
            'email' => ['email', 'email_address'],
            'occupation' => ['occupation', 'work', 'job'],
            'education' => ['education', 'educational_attainment', 'education_level'],
            'religion' => ['religion', 'religious_affiliation'],
            'ethnicity' => ['ethnicity', 'ethnic_group'],
            'citizenship' => ['citizenship', 'nationality'],
            'blood_type' => ['blood_type', 'bloodtype', 'blood_group'],
            'height' => ['height', 'height_cm'],
            'weight' => ['weight', 'weight_kg'],
            'complexion' => ['complexion', 'skin_color'],
            'registered_voter' => ['registered_voter', 'voter', 'is_voter'],
            'resident_voter' => ['resident_voter', 'local_voter'],
            'is_senior' => ['is_senior', 'senior_citizen', 'senior'],
            'is_4ps' => ['is_4ps', '4ps', 'pantawid', 'pantawid_beneficiary'],
            'is_pwd' => ['is_pwd', 'pwd', 'disabled', 'person_with_disability'],
            'pwd_type' => ['pwd_type', 'disability_type', 'disability'],
            'is_ip' => ['is_ip', 'indigenous_people', 'ip'],
            'ip_tribe' => ['ip_tribe', 'tribe', 'ethnic_tribe'],
            'id_type' => ['id_type', 'identification_type'],
            'id_number' => ['id_number', 'identification_number', 'id'],
        ];

        foreach ($fieldMapping as $field => $possibleKeys) {
            $value = $this->findValueInRow($row, $possibleKeys);
            if ($value !== null) {
                $data[$field] = $this->normalizeFieldValue($field, $value);
            }
        }

        return $data;
    }

    /**
     * Find a value in the row using multiple possible keys.
     */
    protected function findValueInRow(array $row, array $possibleKeys): ?string
    {
        foreach ($possibleKeys as $key) {
            // Try exact match first
            if (isset($row[$key])) {
                return trim($row[$key]);
            }
            
            // Try case-insensitive match
            foreach ($row as $rowKey => $value) {
                if (strcasecmp($rowKey, $key) === 0) {
                    return trim($value);
                }
            }
        }
        
        return null;
    }

    /**
     * Normalize field values based on their type.
     */
    protected function normalizeFieldValue(string $field, string $value): mixed
    {
        if (empty($value) || strtolower($value) === 'null' || strtolower($value) === 'n/a') {
            return null;
        }

        switch ($field) {
            case 'birth_date':
                return $this->normalizeDateValue($value);
                
            case 'gender':
                return $this->normalizeGenderValue($value);
                
            case 'civil_status':
                return $this->normalizeCivilStatusValue($value);
                
            case 'registered_voter':
            case 'resident_voter':
            case 'is_senior':
            case 'is_4ps':
            case 'is_pwd':
            case 'is_ip':
                return $this->normalizeBooleanValue($value);
                
            case 'height':
            case 'weight':
                return $this->normalizeNumericValue($value);
                
            case 'mobile':
                return $this->normalizeMobileValue($value);
                
            case 'email':
                return $this->normalizeEmailValue($value);
                
            case 'zone':
                return $this->normalizeZoneValue($value);
                
            default:
                return $this->normalizeStringValue($value);
        }
    }

    /**
     * Normalize date values.
     */
    protected function normalizeDateValue(string $value): ?string
    {
        try {
            $date = Carbon::parse($value);
            return $date->format('Y-m-d');
        } catch (Exception $e) {
            throw new Exception("Invalid date format: {$value}. Expected format: YYYY-MM-DD or MM/DD/YYYY");
        }
    }

    /**
     * Normalize gender values.
     */
    protected function normalizeGenderValue(string $value): string
    {
        $value = strtolower($value);
        
        if (in_array($value, ['m', 'male', 'man', 'boy', 'lalaki'])) {
            return 'male';
        }
        
        if (in_array($value, ['f', 'female', 'woman', 'girl', 'babae'])) {
            return 'female';
        }
        
        return 'other';
    }

    /**
     * Normalize civil status values.
     */
    protected function normalizeCivilStatusValue(string $value): string
    {
        $value = strtolower($value);
        
        $mapping = [
            'single' => ['single', 'unmarried', 'bachelor', 'spinster'],
            'married' => ['married', 'wed'],
            'widowed' => ['widowed', 'widow', 'widower'],
            'separated' => ['separated', 'legally_separated'],
            'divorced' => ['divorced'],
            'annulled' => ['annulled', 'annulment'],
        ];
        
        foreach ($mapping as $status => $variants) {
            if (in_array($value, $variants)) {
                return $status;
            }
        }
        
        return 'single'; // Default
    }

    /**
     * Normalize boolean values.
     */
    protected function normalizeBooleanValue(string $value): bool
    {
        $value = strtolower(trim($value));
        
        return in_array($value, ['1', 'true', 'yes', 'y', 'oo', 'opo']);
    }

    /**
     * Normalize numeric values.
     */
    protected function normalizeNumericValue(string $value): ?float
    {
        $numeric = preg_replace('/[^0-9.]/', '', $value);
        return $numeric !== '' ? (float) $numeric : null;
    }

    /**
     * Normalize mobile phone values.
     */
    protected function normalizeMobileValue(string $value): ?string
    {
        // Remove non-numeric characters
        $mobile = preg_replace('/\D/', '', $value);
        
        // Convert to Philippine format
        if (strlen($mobile) === 11 && substr($mobile, 0, 1) === '0') {
            return '63' . substr($mobile, 1);
        }
        
        if (strlen($mobile) === 10) {
            return '63' . $mobile;
        }
        
        if (strlen($mobile) === 12 && substr($mobile, 0, 2) === '63') {
            return $mobile;
        }
        
        return $mobile ?: null;
    }

    /**
     * Normalize email values.
     */
    protected function normalizeEmailValue(string $value): ?string
    {
        $email = filter_var($value, FILTER_VALIDATE_EMAIL);
        return $email ?: null;
    }

    /**
     * Normalize zone values.
     */
    protected function normalizeZoneValue(string $value): ?string
    {
        // Extract numeric zone value
        preg_match('/\d+/', $value, $matches);
        return $matches[0] ?? $value;
    }

    /**
     * Normalize string values.
     */
    protected function normalizeStringValue(string $value): ?string
    {
        $value = trim($value);
        return $value !== '' ? $value : null;
    }

    /**
     * Validate row data.
     */
    protected function validateRowData(array $data, int $lineNumber): void
    {
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'suffix' => 'nullable|string|max:10',
            'birth_date' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'civil_status' => 'nullable|in:single,married,widowed,separated,divorced,annulled',
            'address' => 'nullable|string|max:500',
            'zone' => 'nullable|string|max:50',
            'mobile' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'occupation' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:255',
            'religion' => 'nullable|string|max:255',
            'ethnicity' => 'nullable|string|max:255',
            'citizenship' => 'nullable|string|max:255',
            'blood_type' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-,Unknown',
            'height' => 'nullable|numeric|min:0|max:300',
            'weight' => 'nullable|numeric|min:0|max:500',
            'complexion' => 'nullable|in:fair,medium,dark,very_dark',
            'registered_voter' => 'nullable|boolean',
            'resident_voter' => 'nullable|boolean',
            'is_senior' => 'nullable|boolean',
            'is_4ps' => 'nullable|boolean',
            'is_pwd' => 'nullable|boolean',
            'pwd_type' => 'nullable|string|max:255',
            'is_ip' => 'nullable|boolean',
            'ip_tribe' => 'nullable|string|max:255',
            'id_type' => 'nullable|string|max:255',
            'id_number' => 'nullable|string|max:255',
        ];

        $validator = Validator::make($data, $rules);
        
        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    /**
     * Check for duplicate inhabitants.
     */
    protected function checkForDuplicates(array $data, int $lineNumber, int $barangayId): void
    {
        $query = Inhabitant::where('barangay_id', $barangayId)
            ->where('first_name', $data['first_name'])
            ->where('last_name', $data['last_name']);

        if (!empty($data['birth_date'])) {
            $query->where('birth_date', $data['birth_date']);
        }

        if (!empty($data['middle_name'])) {
            $query->where('middle_name', $data['middle_name']);
        }

        $existing = $query->first();
        
        if ($existing) {
            throw new Exception("Duplicate inhabitant found: {$data['first_name']} {$data['last_name']} (ID: {$existing->id})");
        }
    }

    /**
     * Create inhabitant record.
     */
    protected function createInhabitantRecord(array $data, User $user, Barangay $barangay): Inhabitant
    {
        $data['barangay_id'] = $barangay->id;
        $data['created_by'] = $user->id;
        $data['updated_by'] = $user->id;
        $data['status'] = 'active';
        $data['registered_at'] = now();

        return Inhabitant::create($data);
    }

    /**
     * Check if a row is empty.
     */
    protected function isEmptyRow(array $row): bool
    {
        $cleanRow = array_filter($row, function($value) {
            return !empty(trim($value));
        });
        
        return empty($cleanRow);
    }

    /**
     * Add an error to the errors collection.
     */
    protected function addError(int $lineNumber, array $row, string $type, mixed $details): void
    {
        $this->errors[] = [
            'line' => $lineNumber,
            'type' => $type,
            'details' => $details,
            'data' => $row,
            'timestamp' => now()->toISOString(),
        ];
    }

    /**
     * Add a warning to the warnings collection.
     */
    protected function addWarning(int $lineNumber, array $row, string $message): void
    {
        $this->warnings[] = [
            'line' => $lineNumber,
            'message' => $message,
            'data' => $row,
            'timestamp' => now()->toISOString(),
        ];
    }

    /**
     * Reset all counters for a new import session.
     */
    protected function resetCounters(): void
    {
        $this->errors = [];
        $this->warnings = [];
        $this->successCount = 0;
        $this->skippedCount = 0;
        $this->errorCount = 0;
    }

    /**
     * Generate a template array for CSV/Excel export.
     */
    public static function getImportTemplate(): array
    {
        return [
            'first_name' => 'Required. First name of the resident',
            'middle_name' => 'Optional. Middle name or initial',
            'last_name' => 'Required. Last name/surname',
            'suffix' => 'Optional. Jr., Sr., III, etc.',
            'birth_date' => 'Required. Format: YYYY-MM-DD or MM/DD/YYYY',
            'gender' => 'Required. Male, Female, or Other',
            'civil_status' => 'Optional. Single, Married, Widowed, Separated, Divorced, Annulled',
            'address' => 'Optional. Complete address within the barangay',
            'zone' => 'Optional. Zone, Purok, or Sitio number',
            'mobile' => 'Optional. Mobile phone number (09XXXXXXXXX or +639XXXXXXXXX)',
            'email' => 'Optional. Email address',
            'occupation' => 'Optional. Current occupation or work',
            'education' => 'Optional. Highest educational attainment',
            'religion' => 'Optional. Religious affiliation',
            'ethnicity' => 'Optional. Ethnic group or nationality',
            'citizenship' => 'Optional. Citizenship (default: Filipino)',
            'blood_type' => 'Optional. A+, A-, B+, B-, AB+, AB-, O+, O-, Unknown',
            'height' => 'Optional. Height in centimeters',
            'weight' => 'Optional. Weight in kilograms',
            'complexion' => 'Optional. Fair, Medium, Dark, Very Dark',
            'registered_voter' => 'Optional. Yes/No - if registered to vote',
            'resident_voter' => 'Optional. Yes/No - if votes in this barangay',
            'is_senior' => 'Optional. Yes/No - senior citizen (auto-calculated if birth_date provided)',
            'is_4ps' => 'Optional. Yes/No - 4Ps beneficiary',
            'is_pwd' => 'Optional. Yes/No - Person with Disability',
            'pwd_type' => 'Optional. Type of disability',
            'is_ip' => 'Optional. Yes/No - Indigenous People',
            'ip_tribe' => 'Optional. Tribe name if Indigenous People',
            'id_type' => 'Optional. Type of government ID',
            'id_number' => 'Optional. Government ID number',
        ];
    }
}
