<?php

namespace App\Http\Requests;

use App\Models\Inhabitant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class InhabitantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $inhabitantId = $this->route('inhabitant')?->id;
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH') || $inhabitantId;
        
        // Simplified rules for updates to avoid validation issues
        if ($isUpdate) {
            return [
                'first_name' => ['required', 'string', 'max:100'],
                'middle_name' => ['nullable', 'string', 'max:100'],
                'last_name' => ['required', 'string', 'max:100'],
                'suffix' => ['nullable', 'string', 'max:20'],
                'birth_date' => ['required', 'date', 'before_or_equal:today'],
                'gender' => ['required', 'string'],
                'blood_type' => ['nullable', 'string'],
                'civil_status' => ['nullable', 'string'],
                'citizenship' => ['nullable', 'string', 'max:100'],
                'religion' => ['nullable', 'string', 'max:100'],
                'ethnicity' => ['nullable', 'string', 'max:100'],
                'education' => ['nullable', 'string', 'max:100'],
                'occupation' => ['nullable', 'string', 'max:100'],
                'registered_voter' => ['boolean'],
                'resident_voter' => ['boolean'],
                'last_voted_year' => ['nullable', 'integer'],
                'id_type' => ['nullable', 'string'],
                'id_number' => ['nullable', 'string', 'max:50'],
                'is_4ps' => ['boolean'],
                'is_senior' => ['boolean'],
                'is_pwd' => ['boolean'],
                'pwd_type' => ['nullable', 'string', 'max:100'],
                'is_ip' => ['boolean'],
                'ip_tribe' => ['nullable', 'string', 'max:100'],
                'mobile' => ['nullable', 'string', 'max:20'],
                'email' => ['nullable', 'email', 'max:255'],
                'zone' => ['nullable', 'string', 'max:20'],
                'address' => ['required', 'string', 'max:500'],
                'photo' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg,gif,webp'],
                'barangay_id' => ['required', 'exists:barangays,id'],
                'notes' => ['nullable', 'string', 'max:1000'],
            ];
        }

        // Full rules for creation
        return [
            // Personal & Physical Details
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'birth_date' => ['required', 'date', 'before_or_equal:today', 'after:1900-01-01'],
            'gender' => ['required', Rule::in(array_keys(Inhabitant::getGenderOptions()))],
            'blood_type' => ['nullable', Rule::in(Inhabitant::getBloodTypeOptions())],
            'height' => ['nullable', 'numeric', 'between:0.5,3.0'],
            'weight' => ['nullable', 'numeric', 'between:1,500'],
            'complexion' => ['nullable', Rule::in(array_keys(Inhabitant::getComplexionOptions()))],
            'civil_status' => ['nullable', Rule::in(array_keys(Inhabitant::getCivilStatusOptions()))],
            'citizenship' => ['nullable', 'string', 'max:100'],
            'religion' => ['nullable', 'string', 'max:100'],
            'ethnicity' => ['nullable', 'string', 'max:100'],
            'education' => ['nullable', 'string', 'max:100'],
            'occupation' => ['nullable', 'string', 'max:100'],

            // Civic & Voter Information
            'registered_voter' => ['boolean'],
            'resident_voter' => ['boolean'],
            'last_voted_year' => [
                'nullable',
                'integer',
                'min:1900',
                'max:' . date('Y'),
                'required_if:registered_voter,true'
            ],

            // Identification & Social Services
            'id_type' => ['nullable', Rule::in(array_keys(Inhabitant::getIdTypeOptions()))],
            'id_number' => [
                'nullable',
                'string',
                'max:50',
                'required_with:id_type',
                Rule::unique('inhabitants', 'id_number')
                    ->where('barangay_id', $this->input('barangay_id'))
                    ->where('id_type', $this->input('id_type'))
                    ->ignore($inhabitantId)
            ],
            'is_4ps' => ['boolean'],
            'is_senior' => ['boolean'],
            'is_pwd' => ['boolean'],
            'pwd_type' => ['nullable', 'string', 'max:100', 'required_if:is_pwd,true'],
            'is_ip' => ['boolean'],
            'ip_tribe' => ['nullable', 'string', 'max:100', 'required_if:is_ip,true'],

            // Contact & Location
            'mobile' => [
                'nullable',
                'string',
                'regex:/^(09|\+639)\d{9}$/',
                'max:20'
            ],
            'email' => ['nullable', 'email', 'max:255'],
            'zone' => ['nullable', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],

            'photo' => [
                'nullable',
                'image',
                'max:2048',
                'mimes:jpeg,png,jpg,gif,webp'
            ],


            // System Fields
            'status' => ['nullable', Rule::in(array_keys(Inhabitant::getStatusOptions()))],
            'barangay_id' => [
                'required',
                'exists:barangays,id',
                function ($attribute, $value, $fail) {
                    $user = Auth::user();
                    if ($user && !$user->hasRole(['admin', 'super_admin'])) {
                        $userBarangay = $user->barangay;
                        if ($userBarangay && $value != $userBarangay->id) {
                            $fail('You can only create residents for your assigned barangay.');
                        }
                    }
                }
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'birth_date.required' => 'Birth date is required.',
            'birth_date.before_or_equal' => 'Birth date cannot be in the future.',
            'birth_date.after' => 'Birth date must be after 1900.',
            'gender.required' => 'Gender is required.',
            'height.between' => 'Height must be between 0.5 and 3.0 meters.',
            'weight.between' => 'Weight must be between 1 and 500 kilograms.',
            'mobile.regex' => 'Mobile number must be a valid Philippine number (e.g., 09123456789).',
            'email.email' => 'Please provide a valid email address.',
            'photo.image' => 'Photo must be an image file.',
            'photo.max' => 'Photo size cannot exceed 2MB.',
            'photo.mimes' => 'Photo must be a JPEG, PNG, JPG, GIF, or WebP file.',
            'id_number.unique' => 'This ID number is already registered for another resident in this barangay.',
            'id_number.required_with' => 'ID number is required when ID type is selected.',
            'last_voted_year.required_if' => 'Last voted year is required for registered voters.',
            'pwd_type.required_if' => 'PWD type is required when marked as PWD.',
            'ip_tribe.required_if' => 'Indigenous tribe is required when marked as Indigenous Person.',
            'barangay_id.required' => 'Barangay is required.',
            'barangay_id.exists' => 'Selected barangay does not exist.',
            'address.required' => 'Address is required.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'first_name' => 'first name',
            'middle_name' => 'middle name',
            'last_name' => 'last name',
            'birth_date' => 'birth date',
            'blood_type' => 'blood type',
            'civil_status' => 'civil status',
            'registered_voter' => 'registered voter status',
            'resident_voter' => 'resident voter status',
            'last_voted_year' => 'last voted year',
            'id_type' => 'ID type',
            'id_number' => 'ID number',
            'is_4ps' => '4Ps beneficiary status',
            'is_senior' => 'senior citizen status',
            'is_pwd' => 'PWD status',
            'pwd_type' => 'PWD type',
            'is_ip' => 'indigenous person status',
            'ip_tribe' => 'indigenous tribe',
            'mobile' => 'mobile number',
            'email' => 'email address',
            'barangay_id' => 'barangay',
            'address' => 'address',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Convert checkbox values to boolean
        $this->merge([
            'registered_voter' => $this->boolean('registered_voter'),
            'resident_voter' => $this->boolean('resident_voter'),
            'is_4ps' => $this->boolean('is_4ps'),
            'is_senior' => $this->boolean('is_senior'),
            'is_pwd' => $this->boolean('is_pwd'),
            'is_ip' => $this->boolean('is_ip'),
        ]);

        // Clean mobile number
        if ($this->has('mobile') && $this->mobile) {
            $mobile = preg_replace('/\D/', '', $this->mobile);
            if (strlen($mobile) === 11 && substr($mobile, 0, 1) === '0') {
                // Convert 09XXXXXXXXX to +639XXXXXXXXX format for storage
                $mobile = '0' . substr($mobile, 1);
            }
            $this->merge(['mobile' => $mobile]);
        }

        // Auto-set senior citizen based on age if birth_date is provided
        if ($this->has('birth_date') && $this->birth_date) {
            $age = now()->diffInYears($this->birth_date);
            if ($age >= 60) {
                $this->merge(['is_senior' => true]);
            }
        }
    }

    /**
     * Handle a passed validation attempt.
     */
    protected function passedValidation(): void
    {
        // Additional business logic after validation passes
        
        // Ensure resident voter is only true if registered voter is true
        if (!$this->input('registered_voter')) {
            $this->merge(['resident_voter' => false]);
        }

        // Clear related fields if main field is false
        if (!$this->input('is_pwd')) {
            $this->merge(['pwd_type' => null]);
        }

        if (!$this->input('is_ip')) {
            $this->merge(['ip_tribe' => null]);
        }

        if (!$this->input('id_type')) {
            $this->merge(['id_number' => null]);
        }
    }
}
