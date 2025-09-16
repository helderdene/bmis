<x-app-with-sidebar>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Register Beneficiaries') }}
            </h2>
            <a href="{{ route('beneficiaries.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back to Beneficiaries
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Registration Method Selection -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Choose Registration Method</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Single Registration -->
                        <div class="registration-method-card" data-method="single">
                            <div class="method-card-inner border-2 border-gray-200 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition-all duration-200 relative">
                                <!-- Selected Indicator -->
                                <div class="selected-indicator absolute top-2 right-2 hidden">
                                    <div class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h4 class="text-sm font-medium text-gray-900">Single Registration</h4>
                                        <p class="text-sm text-gray-500">Register one beneficiary at a time</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bulk Multi-Select -->
                        <div class="registration-method-card" data-method="bulk-select">
                            <div class="method-card-inner border-2 border-gray-200 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition-all duration-200 relative">
                                <!-- Selected Indicator -->
                                <div class="selected-indicator absolute top-2 right-2 hidden">
                                    <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h4 class="text-sm font-medium text-gray-900">Bulk Multi-Select</h4>
                                        <p class="text-sm text-gray-500">Select multiple inhabitants from list</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CSV Import -->
                        <div class="registration-method-card" data-method="csv-import">
                            <div class="method-card-inner border-2 border-gray-200 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition-all duration-200 relative">
                                <!-- Selected Indicator -->
                                <div class="selected-indicator absolute top-2 right-2 hidden">
                                    <div class="w-6 h-6 bg-purple-500 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h4 class="text-sm font-medium text-gray-900">CSV Import</h4>
                                        <p class="text-sm text-gray-500">Upload CSV file with beneficiary data</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Single Registration Form -->
            <div id="single-form" class="registration-form hidden">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Single Beneficiary Registration</h3>
                        <form method="POST" action="{{ route('beneficiaries.store') }}" class="space-y-6">
                            @csrf
                            <input type="hidden" name="registration_type" value="single">

                            <!-- Program Selection -->
                            <div>
                                <x-input-label for="program_id" :value="__('Program')" />
                                <select id="program_id" name="program_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">Select a Program</option>
                                    @foreach($programs as $program)
                                        <option value="{{ $program->id }}" 
                                                data-benefit-amount="{{ $program->benefit_amount }}"
                                                data-program-type="{{ $program->type }}"
                                                {{ old('program_id', $selectedProgram?->id) == $program->id ? 'selected' : '' }}>
                                            {{ $program->name }} - {{ $program->type }}
                                            @if($program->benefit_amount)
                                                (₱{{ number_format($program->benefit_amount, 2) }})
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('program_id')" class="mt-2" />
                            </div>

                            <!-- Program Details Display -->
                            <div id="program-details" class="hidden bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-medium text-blue-900">Program Details</h4>
                                <div class="mt-2 text-sm text-blue-700">
                                    <p><strong>Type:</strong> <span id="program-type-display"></span></p>
                                    <p><strong>Benefit Amount:</strong> ₱<span id="benefit-amount-display">0.00</span></p>
                                </div>
                            </div>

                            <!-- Inhabitant Selection -->
                            <div>
                                <x-input-label for="inhabitant_id" :value="__('Inhabitant')" />
                                <select id="inhabitant_id" name="inhabitant_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">Select an Inhabitant</option>
                                    @foreach($inhabitants as $inhabitant)
                                        <option value="{{ $inhabitant->id }}" 
                                                data-full-name="{{ $inhabitant->full_name }}"
                                                data-id-number="{{ $inhabitant->id_number }}"
                                                data-age="{{ $inhabitant->age }}"
                                                {{ old('inhabitant_id', $selectedInhabitant?->id) == $inhabitant->id ? 'selected' : '' }}>
                                            {{ $inhabitant->full_name }} (ID: {{ $inhabitant->id_number }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('inhabitant_id')" class="mt-2" />
                            </div>

                            <!-- Priority Level -->
                            <div>
                                <x-input-label for="priority_level" :value="__('Priority Level')" />
                                <select id="priority_level" name="priority_level" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">Select Priority Level</option>
                                    <option value="high" {{ old('priority_level') == 'high' ? 'selected' : '' }}>High Priority</option>
                                    <option value="medium" {{ old('priority_level') == 'medium' ? 'selected' : '' }}>Medium Priority</option>
                                    <option value="low" {{ old('priority_level') == 'low' ? 'selected' : '' }}>Low Priority</option>
                                </select>
                                <x-input-error :messages="$errors->get('priority_level')" class="mt-2" />
                            </div>

                            <!-- Notes -->
                            <div>
                                <x-input-label for="notes" :value="__('Notes (Optional)')" />
                                <textarea id="notes" name="notes" rows="3" 
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                          placeholder="Any additional notes about this registration...">{{ old('notes') }}</textarea>
                                <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                            </div>

                            <!-- Registration Date -->
                            <div>
                                <x-input-label for="registered_at" :value="__('Registration Date')" />
                                <input type="date" id="registered_at" name="registered_at" 
                                       value="{{ old('registered_at', date('Y-m-d')) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                       required>
                                <x-input-error :messages="$errors->get('registered_at')" class="mt-2" />
                            </div>

                            <!-- Submit Buttons -->
                            <div class="flex items-center justify-end space-x-4">
                                <a href="{{ route('beneficiaries.index') }}" 
                                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                    Cancel
                                </a>
                                <button type="submit" 
                                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Register Beneficiary
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Bulk Multi-Select Form -->
            <div id="bulk-select-form" class="registration-form hidden">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Bulk Registration - Multi-Select</h3>
                        <form method="POST" action="{{ route('beneficiaries.bulk-store') }}" class="space-y-6">
                            @csrf
                            <input type="hidden" name="registration_type" value="bulk_select">

                            <!-- Program Selection -->
                            <div>
                                <x-input-label for="bulk_program_id" :value="__('Program')" />
                                <select id="bulk_program_id" name="program_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">Select a Program</option>
                                    @foreach($programs as $program)
                                        <option value="{{ $program->id }}" 
                                                data-benefit-amount="{{ $program->benefit_amount }}"
                                                data-program-type="{{ $program->type }}">
                                            {{ $program->name }} - {{ $program->type }}
                                            @if($program->benefit_amount)
                                                (₱{{ number_format($program->benefit_amount, 2) }})
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('program_id')" class="mt-2" />
                            </div>

                            <!-- Bulk Settings -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Default Priority Level -->
                                <div>
                                    <x-input-label for="bulk_priority_level" :value="__('Default Priority Level')" />
                                    <select id="bulk_priority_level" name="priority_level" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        <option value="medium">Medium Priority</option>
                                        <option value="high">High Priority</option>
                                        <option value="low">Low Priority</option>
                                    </select>
                                    <p class="mt-1 text-sm text-gray-500">This will be applied to all selected beneficiaries.</p>
                                </div>

                                <!-- Registration Date -->
                                <div>
                                    <x-input-label for="bulk_registered_at" :value="__('Registration Date')" />
                                    <input type="date" id="bulk_registered_at" name="registered_at" 
                                           value="{{ date('Y-m-d') }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                           required>
                                </div>
                            </div>

                            <!-- Inhabitant Selection -->
                            <div>
                                <div class="flex justify-between items-center mb-4">
                                    <x-input-label :value="__('Select Inhabitants')" />
                                    <div class="flex space-x-2">
                                        <button type="button" id="select-all-btn" class="text-sm bg-blue-100 text-blue-700 px-3 py-1 rounded">
                                            Select All
                                        </button>
                                        <button type="button" id="clear-all-btn" class="text-sm bg-red-100 text-red-700 px-3 py-1 rounded">
                                            Clear All
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Filters -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <!-- Barangay Filter -->
                                    <div>
                                        <label for="barangay-filter" class="block text-sm font-medium text-gray-700 mb-1">Filter by Barangay</label>
                                        <select id="barangay-filter" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="">All Barangays</option>
                                            @if(Auth::user()->hasPermissionTo('barangay.manage_all'))
                                                @php
                                                    $barangays = \App\Models\Barangay::orderBy('name')->get();
                                                @endphp
                                                @foreach($barangays as $barangay)
                                                    <option value="{{ $barangay->id }}">{{ $barangay->name }}</option>
                                                @endforeach
                                            @else
                                                <option value="{{ Auth::user()->barangay?->id }}" selected>{{ Auth::user()->barangay?->name }}</option>
                                            @endif
                                        </select>
                                    </div>
                                    
                                    <!-- Search Filter -->
                                    <div>
                                        <label for="inhabitant-search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                                        <input type="text" id="inhabitant-search" placeholder="Search by name or ID..." 
                                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                </div>

                                <!-- Inhabitants List -->
                                <div class="max-h-96 overflow-y-auto border border-gray-300 rounded-md">
                                    <div class="space-y-1 p-2">
                                        @foreach($inhabitants as $inhabitant)
                                            <label class="inhabitant-item flex items-center p-3 hover:bg-gray-50 rounded cursor-pointer" 
                                                   data-name="{{ strtolower($inhabitant->full_name) }}" 
                                                   data-id="{{ strtolower($inhabitant->id_number) }}"
                                                   data-barangay-id="{{ $inhabitant->barangay_id }}"
                                                   data-barangay-name="{{ strtolower($inhabitant->barangay->name ?? '') }}">
                                                <input type="checkbox" name="inhabitant_ids[]" value="{{ $inhabitant->id }}" 
                                                       class="inhabitant-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                <div class="ml-3 flex-1">
                                                    <div class="flex justify-between">
                                                        <div>
                                                            <p class="text-sm font-medium text-gray-900">{{ $inhabitant->full_name }}</p>
                                                            <p class="text-sm text-gray-500">ID: {{ $inhabitant->id_number }} • Age: {{ $inhabitant->age }} • {{ $inhabitant->barangay->name ?? 'No Barangay' }}</p>
                                                        </div>
                                                        <div class="text-sm text-gray-500">
                                                            {{ $inhabitant->address }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                                <p class="mt-2 text-sm text-gray-500">
                                    <span id="selected-count">0</span> inhabitants selected
                                </p>
                                <x-input-error :messages="$errors->get('inhabitant_ids')" class="mt-2" />
                            </div>

                            <!-- Bulk Notes -->
                            <div>
                                <x-input-label for="bulk_notes" :value="__('Notes (Optional)')" />
                                <textarea id="bulk_notes" name="notes" rows="3" 
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                          placeholder="Any additional notes for all selected registrations..."></textarea>
                                <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                            </div>

                            <!-- Submit Buttons -->
                            <div class="flex items-center justify-end space-x-4">
                                <a href="{{ route('beneficiaries.index') }}" 
                                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                    Cancel
                                </a>
                                <button type="submit" id="bulk-register-btn" disabled
                                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded disabled:bg-gray-300">
                                    Register <span id="register-count">0</span> Beneficiaries
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- CSV Import Form -->
            <div id="csv-import-form" class="registration-form hidden">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">CSV Import Registration</h3>
                        
                        <!-- Instructions -->
                        <div class="bg-blue-50 border border-blue-200 rounded-md p-4 mb-6">
                            <h4 class="text-sm font-medium text-blue-900 mb-2">CSV Format Instructions</h4>
                            <div class="text-sm text-blue-700">
                                <p class="mb-2">Your CSV file should have the following columns (in this exact order):</p>
                                <ul class="list-disc list-inside space-y-1">
                                    <li><strong>inhabitant_id</strong> - ID number of the inhabitant</li>
                                    <li><strong>priority_level</strong> - high, medium, or low</li>
                                    <li><strong>notes</strong> - Optional notes (can be empty)</li>
                                </ul>
                                <div class="mt-3">
                                    <a href="{{ route('beneficiaries.download-template') }}" 
                                       class="text-blue-600 hover:text-blue-800 underline">
                                        Download CSV Template
                                    </a>
                                </div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('beneficiaries.csv-import') }}" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            <input type="hidden" name="registration_type" value="csv_import">

                            <!-- Program Selection -->
                            <div>
                                <x-input-label for="csv_program_id" :value="__('Program')" />
                                <select id="csv_program_id" name="program_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">Select a Program</option>
                                    @foreach($programs as $program)
                                        <option value="{{ $program->id }}">
                                            {{ $program->name }} - {{ $program->type }}
                                            @if($program->benefit_amount)
                                                (₱{{ number_format($program->benefit_amount, 2) }})
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('program_id')" class="mt-2" />
                            </div>

                            <!-- CSV File Upload -->
                            <div>
                                <x-input-label for="csv_file" :value="__('CSV File')" />
                                <input type="file" id="csv_file" name="csv_file" accept=".csv" 
                                       class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                       required>
                                <x-input-error :messages="$errors->get('csv_file')" class="mt-2" />
                                <p class="mt-1 text-sm text-gray-500">Only CSV files are allowed. Maximum file size: 5MB.</p>
                            </div>

                            <!-- Default Registration Date -->
                            <div>
                                <x-input-label for="csv_registered_at" :value="__('Registration Date')" />
                                <input type="date" id="csv_registered_at" name="registered_at" 
                                       value="{{ date('Y-m-d') }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                       required>
                                <p class="mt-1 text-sm text-gray-500">This date will be applied to all imported registrations.</p>
                            </div>

                            <!-- Import Options -->
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-medium text-gray-900 mb-3">Import Options</h4>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="skip_duplicates" value="1" checked
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <span class="ml-2 text-sm text-gray-700">Skip duplicate registrations (same inhabitant + program)</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="validate_inhabitants" value="1" checked
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <span class="ml-2 text-sm text-gray-700">Validate that all inhabitants exist in the system</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="send_notifications" value="1"
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <span class="ml-2 text-sm text-gray-700">Send notifications for successful registrations</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="flex items-center justify-end space-x-4">
                                <a href="{{ route('beneficiaries.index') }}" 
                                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                    Cancel
                                </a>
                                <button type="submit" 
                                        class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                                    Import CSV
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for dynamic form behavior -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Registration method selection
            const methodCards = document.querySelectorAll('.registration-method-card');
            const registrationForms = document.querySelectorAll('.registration-form');

            function selectMethod(method) {
                console.log('Selecting method:', method); // Debug log
                console.log('Available forms:', document.querySelectorAll('.registration-form')); // Debug log
                
                // Remove active state from all cards
                methodCards.forEach(card => {
                    const cardInner = card.querySelector('.method-card-inner');
                    const indicator = card.querySelector('.selected-indicator');
                    
                    cardInner.classList.remove('border-blue-500', 'border-green-500', 'border-purple-500', 'bg-blue-50', 'bg-green-50', 'bg-purple-50');
                    cardInner.classList.add('border-gray-200');
                    indicator.classList.add('hidden');
                });
                
                // Add active state to selected card
                const selectedCard = document.querySelector(`[data-method="${method}"]`);
                if (selectedCard) {
                    const cardInner = selectedCard.querySelector('.method-card-inner');
                    const indicator = selectedCard.querySelector('.selected-indicator');
                    
                    cardInner.classList.remove('border-gray-200');
                    
                    // Apply method-specific styling
                    if (method === 'single') {
                        cardInner.classList.add('border-blue-500', 'bg-blue-50');
                    } else if (method === 'bulk-select') {
                        cardInner.classList.add('border-green-500', 'bg-green-50');
                    } else if (method === 'csv-import') {
                        cardInner.classList.add('border-purple-500', 'bg-purple-50');
                    }
                    
                    indicator.classList.remove('hidden');
                }
                
                // Hide all forms
                registrationForms.forEach(form => {
                    form.classList.add('hidden');
                });
                
                // Show selected form - use exact IDs from HTML
                let formId;
                if (method === 'single') {
                    formId = 'single-form';
                } else if (method === 'bulk-select') {
                    formId = 'bulk-select-form';
                } else if (method === 'csv-import') {
                    formId = 'csv-import-form';
                }
                
                console.log('Looking for form with ID:', formId); // Debug log
                const selectedForm = document.getElementById(formId);
                if (selectedForm) {
                    selectedForm.classList.remove('hidden');
                    console.log('Successfully showing form:', formId); // Debug log
                } else {
                    console.error('Form not found:', formId); // Debug log
                    console.log('All elements with registration-form class:', document.querySelectorAll('.registration-form'));
                }
            }

            methodCards.forEach(card => {
                card.addEventListener('click', function() {
                    const method = this.dataset.method;
                    selectMethod(method);
                });
            });

            // Single registration form handlers
            const programSelect = document.getElementById('program_id');
            const programDetails = document.getElementById('program-details');
            
            if (programSelect) {
                programSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    
                    if (this.value) {
                        const benefitAmount = selectedOption.dataset.benefitAmount || '0.00';
                        const programType = selectedOption.dataset.programType || '';
                        
                        document.getElementById('program-type-display').textContent = programType;
                        document.getElementById('benefit-amount-display').textContent = parseFloat(benefitAmount).toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                        
                        programDetails.classList.remove('hidden');
                    } else {
                        programDetails.classList.add('hidden');
                    }
                });
            }

            // Bulk registration handlers
            const inhabitantCheckboxes = document.querySelectorAll('.inhabitant-checkbox');
            const selectedCountSpan = document.getElementById('selected-count');
            const registerCountSpan = document.getElementById('register-count');
            const bulkRegisterBtn = document.getElementById('bulk-register-btn');
            const selectAllBtn = document.getElementById('select-all-btn');
            const clearAllBtn = document.getElementById('clear-all-btn');
            const inhabitantSearch = document.getElementById('inhabitant-search');
            const barangayFilter = document.getElementById('barangay-filter');

            function updateSelectedCount() {
                const selectedCount = document.querySelectorAll('.inhabitant-checkbox:checked').length;
                selectedCountSpan.textContent = selectedCount;
                registerCountSpan.textContent = selectedCount;
                bulkRegisterBtn.disabled = selectedCount === 0;
                
                if (selectedCount > 0) {
                    bulkRegisterBtn.classList.remove('disabled:bg-gray-300');
                } else {
                    bulkRegisterBtn.classList.add('disabled:bg-gray-300');
                }
            }

            // Checkbox change handlers
            inhabitantCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelectedCount);
            });

            // Select all button (only visible/filtered inhabitants)
            if (selectAllBtn) {
                selectAllBtn.addEventListener('click', function() {
                    const visibleCheckboxes = document.querySelectorAll('.inhabitant-item:not([style*="display: none"]) .inhabitant-checkbox');
                    visibleCheckboxes.forEach(checkbox => {
                        checkbox.checked = true;
                    });
                    updateSelectedCount();
                });
            }

            // Clear all button
            if (clearAllBtn) {
                clearAllBtn.addEventListener('click', function() {
                    inhabitantCheckboxes.forEach(checkbox => {
                        checkbox.checked = false;
                    });
                    updateSelectedCount();
                });
            }

            // Combined filtering function
            function filterInhabitants() {
                const searchTerm = inhabitantSearch ? inhabitantSearch.value.toLowerCase() : '';
                const selectedBarangay = barangayFilter ? barangayFilter.value : '';
                const inhabitantItems = document.querySelectorAll('.inhabitant-item');
                
                inhabitantItems.forEach(item => {
                    const name = item.dataset.name || '';
                    const id = item.dataset.id || '';
                    const barangayId = item.dataset.barangayId || '';
                    
                    const matchesSearch = !searchTerm || name.includes(searchTerm) || id.includes(searchTerm);
                    const matchesBarangay = !selectedBarangay || barangayId === selectedBarangay;
                    
                    if (matchesSearch && matchesBarangay) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            }

            // Search functionality
            if (inhabitantSearch) {
                inhabitantSearch.addEventListener('input', filterInhabitants);
            }

            // Barangay filter functionality
            if (barangayFilter) {
                barangayFilter.addEventListener('change', filterInhabitants);
            }

            // Initialize the first method as default
            if (methodCards.length > 0) {
                selectMethod('single'); // Default to single registration
            }

            // Initialize selected count for bulk registration
            updateSelectedCount();
        });
    </script>
</x-app-with-sidebar>
