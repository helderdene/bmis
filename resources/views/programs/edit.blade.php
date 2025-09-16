<x-app-with-sidebar>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Program: ') . $program->name }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('programs.show', $program) }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    View Program
                </a>
                <a href="{{ route('programs.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to Programs
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Status Alert -->
            @if($program->status === 'active' && $program->beneficiaries()->count() > 0)
                <div class="mb-6 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                    <strong>Notice:</strong> This program has {{ $program->beneficiaries()->count() }} registered beneficiaries. Changes should be made carefully.
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('programs.update', $program) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Basic Information -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Program Name -->
                                <div>
                                    <x-input-label for="name" :value="__('Program Name')" />
                                    <x-text-input id="name" name="name" type="text" 
                                                  class="mt-1 block w-full" 
                                                  :value="old('name', $program->name)" 
                                                  required autofocus />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>

                                <!-- Program Type -->
                                <div>
                                    <x-input-label for="type" :value="__('Program Type')" />
                                    <select id="type" name="type" 
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                            required>
                                        <option value="">Select Type</option>
                                        <option value="cash_assistance" {{ old('type', $program->type) == 'cash_assistance' ? 'selected' : '' }}>Cash Assistance</option>
                                        <option value="food_assistance" {{ old('type', $program->type) == 'food_assistance' ? 'selected' : '' }}>Food Assistance</option>
                                        <option value="medical_assistance" {{ old('type', $program->type) == 'medical_assistance' ? 'selected' : '' }}>Medical Assistance</option>
                                        <option value="educational_assistance" {{ old('type', $program->type) == 'educational_assistance' ? 'selected' : '' }}>Educational Assistance</option>
                                        <option value="housing_assistance" {{ old('type', $program->type) == 'housing_assistance' ? 'selected' : '' }}>Housing Assistance</option>
                                        <option value="livelihood_program" {{ old('type', $program->type) == 'livelihood_program' ? 'selected' : '' }}>Livelihood Program</option>
                                        <option value="disaster_relief" {{ old('type', $program->type) == 'disaster_relief' ? 'selected' : '' }}>Disaster Relief</option>
                                        <option value="senior_citizen" {{ old('type', $program->type) == 'senior_citizen' ? 'selected' : '' }}>Senior Citizen Program</option>
                                        <option value="pwd_assistance" {{ old('type', $program->type) == 'pwd_assistance' ? 'selected' : '' }}>PWD Assistance</option>
                                        <option value="other" {{ old('type', $program->type) == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('type')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mt-6">
                                <x-input-label for="description" :value="__('Description')" />
                                <textarea id="description" name="description" rows="4" 
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                          placeholder="Describe the purpose and goals of this program...">{{ old('description', $program->description) }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Financial Information -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Financial Information</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Benefit Amount -->
                                <div>
                                    <x-input-label for="benefit_amount" :value="__('Benefit Amount per Beneficiary')" />
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">₱</span>
                                        </div>
                                        <input type="number" id="benefit_amount" name="benefit_amount" step="0.01" min="0"
                                               value="{{ old('benefit_amount', $program->benefit_amount) }}"
                                               class="block w-full pl-7 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                               placeholder="0.00">
                                    </div>
                                    <x-input-error :messages="$errors->get('benefit_amount')" class="mt-2" />
                                    <p class="mt-1 text-sm text-gray-500">Leave empty for non-monetary benefits.</p>
                                </div>

                                <!-- Total Budget -->
                                <div>
                                    <x-input-label for="total_budget" :value="__('Total Program Budget (Optional)')" />
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">₱</span>
                                        </div>
                                        <input type="number" id="total_budget" name="total_budget" step="0.01" min="0"
                                               value="{{ old('total_budget', $program->total_budget) }}"
                                               class="block w-full pl-7 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                               placeholder="0.00">
                                    </div>
                                    <x-input-error :messages="$errors->get('total_budget')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Timeline -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Program Timeline</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <!-- Start Date -->
                                <div>
                                    <x-input-label for="start_date" :value="__('Start Date')" />
                                    <input type="date" id="start_date" name="start_date" 
                                           value="{{ old('start_date', $program->start_date?->format('Y-m-d')) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                                </div>

                                <!-- End Date -->
                                <div>
                                    <x-input-label for="end_date" :value="__('End Date')" />
                                    <input type="date" id="end_date" name="end_date" 
                                           value="{{ old('end_date', $program->end_date?->format('Y-m-d')) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                                </div>

                                <!-- Registration Deadline -->
                                <div>
                                    <x-input-label for="registration_deadline" :value="__('Registration Deadline')" />
                                    <input type="date" id="registration_deadline" name="registration_deadline" 
                                           value="{{ old('registration_deadline', $program->registration_deadline?->format('Y-m-d')) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <x-input-error :messages="$errors->get('registration_deadline')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Requirements and Eligibility -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Requirements and Eligibility</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Eligibility Criteria -->
                                <div>
                                    <x-input-label for="eligibility_criteria" :value="__('Eligibility Criteria')" />
                                    <textarea id="eligibility_criteria" name="eligibility_criteria" rows="4" 
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                              placeholder="List the criteria that beneficiaries must meet...">{{ old('eligibility_criteria', $program->eligibility_criteria) }}</textarea>
                                    <x-input-error :messages="$errors->get('eligibility_criteria')" class="mt-2" />
                                </div>

                                <!-- Required Documents -->
                                <div>
                                    <x-input-label for="required_documents" :value="__('Required Documents')" />
                                    <textarea id="required_documents" name="required_documents" rows="4" 
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                              placeholder="List the documents beneficiaries need to provide...">{{ old('required_documents', $program->required_documents) }}</textarea>
                                    <x-input-error :messages="$errors->get('required_documents')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Program Settings -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Program Settings</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Status -->
                                <div>
                                    <x-input-label for="status" :value="__('Program Status')" />
                                    <select id="status" name="status" 
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                            required>
                                        <option value="draft" {{ old('status', $program->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="active" {{ old('status', $program->status) == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="paused" {{ old('status', $program->status) == 'paused' ? 'selected' : '' }}>Paused</option>
                                        <option value="completed" {{ old('status', $program->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ old('status', $program->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                                </div>

                                <!-- Maximum Beneficiaries -->
                                <div>
                                    <x-input-label for="max_beneficiaries" :value="__('Maximum Beneficiaries (Optional)')" />
                                    <input type="number" id="max_beneficiaries" name="max_beneficiaries" min="1"
                                           value="{{ old('max_beneficiaries', $program->max_beneficiaries) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                           placeholder="No limit">
                                    <x-input-error :messages="$errors->get('max_beneficiaries')" class="mt-2" />
                                    <p class="mt-1 text-sm text-gray-500">Leave empty for no limit.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Contact Information</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Contact Person -->
                                <div>
                                    <x-input-label for="contact_person" :value="__('Contact Person')" />
                                    <x-text-input id="contact_person" name="contact_person" type="text" 
                                                  class="mt-1 block w-full" 
                                                  :value="old('contact_person', $program->contact_person)" />
                                    <x-input-error :messages="$errors->get('contact_person')" class="mt-2" />
                                </div>

                                <!-- Contact Number -->
                                <div>
                                    <x-input-label for="contact_number" :value="__('Contact Number')" />
                                    <x-text-input id="contact_number" name="contact_number" type="text" 
                                                  class="mt-1 block w-full" 
                                                  :value="old('contact_number', $program->contact_number)" />
                                    <x-input-error :messages="$errors->get('contact_number')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                            <a href="{{ route('programs.show', $program) }}" 
                               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Program
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Danger Zone -->
            @can('programs.delete')
                @if($program->beneficiaries()->count() === 0)
                    <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg border-red-200 border">
                        <div class="p-6 bg-red-50">
                            <h3 class="text-lg font-medium text-red-900 mb-4">Danger Zone</h3>
                            <p class="text-sm text-red-700 mb-4">
                                Once you delete this program, there is no going back. This action cannot be undone.
                            </p>
                            
                            <form method="POST" action="{{ route('programs.destroy', $program) }}" 
                                  onsubmit="return confirm('Are you absolutely sure? This action cannot be undone and will delete all associated data.')" 
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    Delete Program
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg border-yellow-200 border">
                        <div class="p-6 bg-yellow-50">
                            <h3 class="text-lg font-medium text-yellow-900 mb-4">Cannot Delete Program</h3>
                            <p class="text-sm text-yellow-700">
                                This program cannot be deleted because it has {{ $program->beneficiaries()->count() }} registered beneficiaries. 
                                You must remove all beneficiaries before deleting the program, or change the program status to "Cancelled" instead.
                            </p>
                        </div>
                    </div>
                @endif
            @endcan
        </div>
    </div>
</x-app-with-sidebar>
