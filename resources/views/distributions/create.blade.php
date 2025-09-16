<x-app-with-sidebar>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Schedule Distribution') }}
            </h2>
            <a href="{{ route('distributions.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back to Distributions
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('distributions.store') }}" class="space-y-6">
                        @csrf

                        <!-- Error Messages -->
                        @if ($errors->any())
                            <div class="bg-red-50 border border-red-200 rounded-md p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-red-800">
                                            There were some errors with your submission
                                        </h3>
                                        <div class="mt-2 text-sm text-red-700">
                                            <ul class="list-disc pl-5 space-y-1">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Beneficiary Selection -->
                        <div>
                            <x-input-label for="beneficiaries" :value="__('Beneficiaries')" />
                            <select id="beneficiaries" name="beneficiaries[]" multiple class="mt-1 block w-full h-48 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                @forelse($beneficiaries as $beneficiary)
                                    <option value="{{ $beneficiary->id }}" 
                                            data-program-name="{{ $beneficiary->program->name }}"
                                            data-program-type="{{ $beneficiary->program->type }}"
                                            data-benefit-amount="{{ $beneficiary->program->benefit_amount }}"
                                            data-priority-level="{{ $beneficiary->priority_level }}"
                                            {{ old('beneficiaries') && in_array($beneficiary->id, old('beneficiaries', [])) || ($beneficiaryId == $beneficiary->id) ? 'selected' : '' }}>
                                        {{ $beneficiary->inhabitant->full_name }} - {{ $beneficiary->program->name }}
                                        (Priority: {{ ucfirst($beneficiary->priority_level) }})
                                    </option>
                                @empty
                                    <option value="" disabled>No eligible beneficiaries available for scheduling</option>
                                @endforelse
                            </select>
                            <x-input-error :messages="$errors->get('beneficiaries')" class="mt-2" />
                            <div class="mt-2 flex gap-2">
                                <button type="button" id="select-all-btn" class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded hover:bg-blue-200">
                                    Select All
                                </button>
                                <button type="button" id="deselect-all-btn" class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200">
                                    Deselect All
                                </button>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">Hold Ctrl (or Cmd on Mac) to select multiple beneficiaries, or use the buttons above.</p>
                        </div>

                        <!-- Beneficiary Details Display -->
                        <div id="beneficiary-details" class="hidden bg-blue-50 p-4 rounded-lg">
                            <h4 class="font-medium text-blue-900">Selected Beneficiaries Summary</h4>
                            <div class="mt-2 text-sm text-blue-700">
                                <p><strong>Total Selected:</strong> <span id="selected-count">0</span></p>
                                <p><strong>Total Benefit Amount:</strong> ₱<span id="total-benefit-amount">0.00</span></p>
                                <div id="selected-beneficiaries-list" class="mt-2 max-h-32 overflow-y-auto">
                                    <!-- Selected beneficiaries will be listed here -->
                                </div>
                            </div>
                        </div>

                        <!-- Distribution Details -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Scheduled Date -->
                            <div>
                                <x-input-label for="scheduled_date" :value="__('Scheduled Distribution Date')" />
                                <input type="date" id="scheduled_date" name="scheduled_date" 
                                       value="{{ old('scheduled_date', date('Y-m-d')) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                       required>
                                <x-input-error :messages="$errors->get('scheduled_date')" class="mt-2" />
                            </div>

                            <!-- Amount (if different from program amount) -->
                            <div>
                                <x-input-label for="amount" :value="__('Distribution Amount (Optional)')" />
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">₱</span>
                                    </div>
                                    <input type="number" id="amount" name="amount" step="0.01" min="0"
                                           value="{{ old('amount') }}"
                                           class="mt-1 block w-full pl-7 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                           placeholder="0.00">
                                </div>
                                <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                                <p class="mt-1 text-sm text-gray-500">Leave empty to use the program's default benefit amount.</p>
                            </div>
                        </div>

                        <!-- Batch Information -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Batch ID -->
                            <div>
                                <x-input-label for="distribution_batch" :value="__('Batch ID (Optional)')" />
                                <input type="text" id="distribution_batch" name="distribution_batch" 
                                       value="{{ old('distribution_batch') }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       placeholder="e.g., BATCH-2024-001">
                                <x-input-error :messages="$errors->get('distribution_batch')" class="mt-2" />
                                <p class="mt-1 text-sm text-gray-500">Leave empty to auto-generate a batch ID.</p>
                            </div>

                            <!-- Distribution Method -->
                            <div>
                                <x-input-label for="distribution_method" :value="__('Distribution Method')" />
                                <select id="distribution_method" name="distribution_method" 
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                        required>
                                    <option value="">Select Method</option>
                                    <option value="cash" {{ old('distribution_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="check" {{ old('distribution_method') == 'check' ? 'selected' : '' }}>Check</option>
                                    <option value="bank_transfer" {{ old('distribution_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                    <option value="voucher" {{ old('distribution_method') == 'voucher' ? 'selected' : '' }}>Voucher</option>
                                    <option value="goods" {{ old('distribution_method') == 'goods' ? 'selected' : '' }}>Goods</option>
                                    <option value="other" {{ old('distribution_method') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                <x-input-error :messages="$errors->get('distribution_method')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Location -->
                        <div>
                            <x-input-label for="distribution_location" :value="__('Distribution Location')" />
                            <input type="text" id="distribution_location" name="distribution_location" 
                                   value="{{ old('distribution_location') }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="e.g., Barangay Hall, Community Center"
                                   required>
                            <x-input-error :messages="$errors->get('distribution_location')" class="mt-2" />
                        </div>

                        <!-- Notes -->
                        <div>
                            <x-input-label for="notes" :value="__('Distribution Notes (Optional)')" />
                            <textarea id="notes" name="notes" rows="3" 
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Any special instructions or notes for this distribution...">{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <!-- Notification Options -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-900 mb-3">Notification Options</h4>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="notify_beneficiary" value="1" 
                                           {{ old('notify_beneficiary') ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <span class="ml-2 text-sm text-gray-700">Notify beneficiary about scheduled distribution</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="notify_admin" value="1" 
                                           {{ old('notify_admin') ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <span class="ml-2 text-sm text-gray-700">Notify administrators about new distribution</span>
                                </label>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('distributions.index') }}" 
                               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Schedule Distribution
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for dynamic form behavior -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const beneficiarySelect = document.getElementById('beneficiaries');
            const beneficiaryDetails = document.getElementById('beneficiary-details');
            const selectedCountDisplay = document.getElementById('selected-count');
            const totalBenefitAmountDisplay = document.getElementById('total-benefit-amount');
            const selectedBeneficiariesList = document.getElementById('selected-beneficiaries-list');
            const amountInput = document.getElementById('amount');

            // Beneficiary selection handler for multiple select
            beneficiarySelect.addEventListener('change', function() {
                const selectedOptions = Array.from(this.selectedOptions);
                
                if (selectedOptions.length > 0) {
                    let totalBenefitAmount = 0;
                    let beneficiariesHtml = '<ul class="list-disc list-inside space-y-1">';
                    
                    selectedOptions.forEach(option => {
                        const benefitAmount = parseFloat(option.dataset.benefitAmount || 0);
                        totalBenefitAmount += benefitAmount;
                        
                        beneficiariesHtml += `<li class="text-xs">
                            ${option.textContent}
                            <span class="text-gray-500">(₱${benefitAmount.toFixed(2)})</span>
                        </li>`;
                    });
                    
                    beneficiariesHtml += '</ul>';
                    
                    selectedCountDisplay.textContent = selectedOptions.length;
                    totalBenefitAmountDisplay.textContent = totalBenefitAmount.toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                    selectedBeneficiariesList.innerHTML = beneficiariesHtml;
                    
                    // Set the amount placeholder to the total benefit amount
                    amountInput.placeholder = totalBenefitAmount.toFixed(2);
                    
                    beneficiaryDetails.classList.remove('hidden');
                } else {
                    beneficiaryDetails.classList.add('hidden');
                    amountInput.placeholder = '0.00';
                }
            });

            // Auto-generate batch ID based on current date
            const batchIdInput = document.getElementById('distribution_batch');
            const generateBatchId = () => {
                const now = new Date();
                const year = now.getFullYear();
                const month = String(now.getMonth() + 1).padStart(2, '0');
                const day = String(now.getDate()).padStart(2, '0');
                const time = String(now.getHours()).padStart(2, '0') + String(now.getMinutes()).padStart(2, '0');
                return `BATCH-${year}${month}${day}-${time}`;
            };

            // Set auto-generated batch ID if empty on form submission
            document.querySelector('form').addEventListener('submit', function() {
                if (!batchIdInput.value.trim()) {
                    batchIdInput.value = generateBatchId();
                }
            });

            // Select All button
            document.getElementById('select-all-btn').addEventListener('click', function() {
                Array.from(beneficiarySelect.options).forEach(option => {
                    if (!option.disabled && option.value) {
                        option.selected = true;
                    }
                });
                beneficiarySelect.dispatchEvent(new Event('change'));
            });

            // Deselect All button
            document.getElementById('deselect-all-btn').addEventListener('click', function() {
                Array.from(beneficiarySelect.options).forEach(option => {
                    if (!option.disabled) {
                        option.selected = false;
                    }
                });
                beneficiarySelect.dispatchEvent(new Event('change'));
            });

            // Check if there are any valid options available
            const hasValidOptions = Array.from(beneficiarySelect.options).some(option => 
                !option.disabled && option.value
            );
            
            if (!hasValidOptions) {
                // Disable buttons and show message
                document.getElementById('select-all-btn').disabled = true;
                document.getElementById('deselect-all-btn').disabled = true;
                document.querySelector('button[type="submit"]').disabled = true;
                document.querySelector('button[type="submit"]').textContent = 'No Eligible Beneficiaries';
                document.querySelector('button[type="submit"]').classList.add('bg-gray-400', 'cursor-not-allowed');
                document.querySelector('button[type="submit"]').classList.remove('bg-blue-500', 'hover:bg-blue-700');
            }

            // Initialize displays if there are pre-selected beneficiaries
            if (beneficiarySelect.selectedOptions.length > 0) {
                beneficiarySelect.dispatchEvent(new Event('change'));
            }
        });
    </script>
</x-app-with-sidebar>
