<x-app-with-sidebar>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Create New Program</h1>
            <a href="{{ route('programs.index') }}" 
               class="text-gray-600 hover:text-gray-900 font-medium">
                ← Back to Programs
            </a>
        </div>
    </x-slot>

    <!-- Program Creation Form -->
    <div class="max-w-4xl mx-auto">
        <form method="POST" action="{{ route('programs.store') }}" class="space-y-6">
            @csrf
            
            <!-- Basic Information Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Program Name -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Program Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name') }}"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="e.g., Pantawid Pamilyang Pilipino Program">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Program Code -->
                    <div>
                        <label for="program_code" class="block text-sm font-medium text-gray-700 mb-2">
                            Program Code
                        </label>
                        <input type="text" 
                               name="program_code" 
                               id="program_code" 
                               value="{{ old('program_code') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="e.g., 4PS-2024">
                        @error('program_code')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Program Type -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                            Program Type <span class="text-red-500">*</span>
                        </label>
                        <select name="type" 
                                id="type" 
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Program Type</option>
                            <option value="cash_assistance" {{ old('type') === 'cash_assistance' ? 'selected' : '' }}>Cash Assistance</option>
                            <option value="food_assistance" {{ old('type') === 'food_assistance' ? 'selected' : '' }}>Food Assistance</option>
                            <option value="medical_assistance" {{ old('type') === 'medical_assistance' ? 'selected' : '' }}>Medical Assistance</option>
                            <option value="educational_assistance" {{ old('type') === 'educational_assistance' ? 'selected' : '' }}>Educational Assistance</option>
                            <option value="livelihood" {{ old('type') === 'livelihood' ? 'selected' : '' }}>Livelihood Program</option>
                            <option value="infrastructure" {{ old('type') === 'infrastructure' ? 'selected' : '' }}>Infrastructure</option>
                            <option value="disaster_relief" {{ old('type') === 'disaster_relief' ? 'selected' : '' }}>Disaster Relief</option>
                            <option value="senior_citizen" {{ old('type') === 'senior_citizen' ? 'selected' : '' }}>Senior Citizen Program</option>
                            <option value="pwd_assistance" {{ old('type') === 'pwd_assistance' ? 'selected' : '' }}>PWD Assistance</option>
                            <option value="housing" {{ old('type') === 'housing' ? 'selected' : '' }}>Housing Program</option>
                            <option value="other" {{ old('type') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Program Scope -->
                    <div>
                        <label for="scope" class="block text-sm font-medium text-gray-700 mb-2">
                            Program Scope <span class="text-red-500">*</span>
                        </label>
                        <select name="scope" 
                                id="scope" 
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Scope</option>
                            <option value="national" {{ old('scope') === 'national' ? 'selected' : '' }}>National</option>
                            <option value="city" {{ old('scope') === 'city' ? 'selected' : '' }}>City</option>
                            <option value="district" {{ old('scope') === 'district' ? 'selected' : '' }}>District</option>
                            <option value="barangay" {{ old('scope') === 'barangay' ? 'selected' : '' }}>Barangay</option>
                        </select>
                        @error('scope')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Benefit Type -->
                    <div>
                        <label for="benefit_type" class="block text-sm font-medium text-gray-700 mb-2">
                            Benefit Type <span class="text-red-500">*</span>
                        </label>
                        <select name="benefit_type" 
                                id="benefit_type" 
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Benefit Type</option>
                            <option value="one_time" {{ old('benefit_type') === 'one_time' ? 'selected' : '' }}>One-time</option>
                            <option value="recurring" {{ old('benefit_type') === 'recurring' ? 'selected' : '' }}>Recurring</option>
                            <option value="as_needed" {{ old('benefit_type') === 'as_needed' ? 'selected' : '' }}>As Needed</option>
                        </select>
                        @error('benefit_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Program Description <span class="text-red-500">*</span>
                        </label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="4" 
                                  required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Describe the purpose and objectives of this program...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Benefit Details Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Benefit Details</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Benefit Amount -->
                    <div>
                        <label for="benefit_amount" class="block text-sm font-medium text-gray-700 mb-2">
                            Benefit Amount (₱)
                        </label>
                        <input type="number" 
                               name="benefit_amount" 
                               id="benefit_amount" 
                               value="{{ old('benefit_amount') }}"
                               step="0.01"
                               min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="0.00">
                        @error('benefit_amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Max Beneficiaries -->
                    <div>
                        <label for="max_beneficiaries" class="block text-sm font-medium text-gray-700 mb-2">
                            Maximum Beneficiaries
                        </label>
                        <input type="number" 
                               name="max_beneficiaries" 
                               id="max_beneficiaries" 
                               value="{{ old('max_beneficiaries') }}"
                               min="1"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Leave empty for unlimited">
                        @error('max_beneficiaries')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Benefit Description -->
                    <div class="md:col-span-2">
                        <label for="benefit_description" class="block text-sm font-medium text-gray-700 mb-2">
                            Benefit Description
                        </label>
                        <textarea name="benefit_description" 
                                  id="benefit_description" 
                                  rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Describe what beneficiaries will receive...">{{ old('benefit_description') }}</textarea>
                        @error('benefit_description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Timeline & Budget Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Timeline & Budget</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Start Date -->
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Start Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="start_date" 
                               id="start_date" 
                               value="{{ old('start_date') }}"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('start_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- End Date -->
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">
                            End Date
                        </label>
                        <input type="date" 
                               name="end_date" 
                               id="end_date" 
                               value="{{ old('end_date') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('end_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Registration Deadline -->
                    <div>
                        <label for="registration_deadline" class="block text-sm font-medium text-gray-700 mb-2">
                            Registration Deadline
                        </label>
                        <input type="date" 
                               name="registration_deadline" 
                               id="registration_deadline" 
                               value="{{ old('registration_deadline') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('registration_deadline')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Total Budget -->
                    <div>
                        <label for="total_budget" class="block text-sm font-medium text-gray-700 mb-2">
                            Total Budget (₱)
                        </label>
                        <input type="number" 
                               name="total_budget" 
                               id="total_budget" 
                               value="{{ old('total_budget') }}"
                               step="0.01"
                               min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="0.00">
                        @error('total_budget')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Administrative Details Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Administrative Details</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Implementing Agency -->
                    <div>
                        <label for="implementing_agency" class="block text-sm font-medium text-gray-700 mb-2">
                            Implementing Agency
                        </label>
                        <input type="text" 
                               name="implementing_agency" 
                               id="implementing_agency" 
                               value="{{ old('implementing_agency') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="e.g., Department of Social Welfare and Development">
                        @error('implementing_agency')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Funding Source -->
                    <div>
                        <label for="funding_source" class="block text-sm font-medium text-gray-700 mb-2">
                            Funding Source
                        </label>
                        <input type="text" 
                               name="funding_source" 
                               id="funding_source" 
                               value="{{ old('funding_source') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="e.g., National Government, LGU Budget">
                        @error('funding_source')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="md:col-span-2">
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                            Additional Notes
                        </label>
                        <textarea name="notes" 
                                  id="notes" 
                                  rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Any additional information or special instructions...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-4 pt-6">
                <a href="{{ route('programs.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50 font-medium transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 font-medium transition-colors">
                    Create Program
                </button>
            </div>
        </form>
    </div>

    <!-- JavaScript for form enhancements -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-calculate end date validation
            const startDate = document.getElementById('start_date');
            const endDate = document.getElementById('end_date');
            const registrationDeadline = document.getElementById('registration_deadline');
            
            startDate.addEventListener('change', function() {
                if (endDate.value && endDate.value < startDate.value) {
                    endDate.value = '';
                }
                if (registrationDeadline.value && registrationDeadline.value > endDate.value) {
                    registrationDeadline.value = '';
                }
                endDate.min = startDate.value;
            });
            
            endDate.addEventListener('change', function() {
                if (registrationDeadline.value && registrationDeadline.value > endDate.value) {
                    registrationDeadline.value = '';
                }
                registrationDeadline.max = endDate.value;
            });
        });
    </script>
</x-app-with-sidebar>
