<x-app-with-sidebar>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Beneficiary Registration') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('beneficiaries.show', $beneficiary) }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    View Details
                </a>
                <a href="{{ route('beneficiaries.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to List
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Current Status Alert -->
            <div class="mb-6">
                @if($beneficiary->status === 'verified')
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                        <strong>Notice:</strong> This beneficiary has been verified. Changes should be made carefully.
                    </div>
                @elseif($beneficiary->status === 'received')
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded">
                        <strong>Notice:</strong> Benefits have been marked as received. Some fields may be restricted.
                    </div>
                @endif
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('beneficiaries.update', $beneficiary) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Current Beneficiary Info -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-900 mb-2">Current Registration</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="font-medium">Inhabitant:</span> {{ $beneficiary->inhabitant->full_name }}
                                </div>
                                <div>
                                    <span class="font-medium">Program:</span> {{ $beneficiary->program->name }}
                                </div>
                                <div>
                                    <span class="font-medium">Status:</span> 
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($beneficiary->status === 'verified') bg-green-100 text-green-800
                                        @elseif($beneficiary->status === 'received') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($beneficiary->status) }}
                                    </span>
                                </div>
                                <div>
                                    <span class="font-medium">Registered:</span> {{ $beneficiary->registered_date->format('M d, Y') }}
                                </div>
                            </div>
                        </div>

                        <!-- Priority Level -->
                        <div>
                            <x-input-label for="priority_level" :value="__('Priority Level')" />
                            <select id="priority_level" name="priority_level" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                    required>
                                <option value="high" {{ old('priority_level', $beneficiary->priority_level) == 'high' ? 'selected' : '' }}>High Priority</option>
                                <option value="medium" {{ old('priority_level', $beneficiary->priority_level) == 'medium' ? 'selected' : '' }}>Medium Priority</option>
                                <option value="low" {{ old('priority_level', $beneficiary->priority_level) == 'low' ? 'selected' : '' }}>Low Priority</option>
                            </select>
                            <x-input-error :messages="$errors->get('priority_level')" class="mt-2" />
                            <p class="mt-1 text-sm text-gray-500">Priority level affects the order of benefit distribution.</p>
                        </div>

                        <!-- Notes -->
                        <div>
                            <x-input-label for="notes" :value="__('Notes')" />
                            <textarea id="notes" name="notes" rows="4" 
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Any additional notes about this registration...">{{ old('notes', $beneficiary->notes) }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <!-- Registration Date -->
                        <div>
                            <x-input-label for="registered_at" :value="__('Registration Date')" />
                            <input type="date" id="registered_at" name="registered_at" 
                                   value="{{ old('registered_at', $beneficiary->registered_date->format('Y-m-d')) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                   required>
                            <x-input-error :messages="$errors->get('registered_at')" class="mt-2" />
                        </div>

                        <!-- Status Management (for authorized users) -->
                        @can('distributions.manage')
                            <div class="border-t pt-6">
                                <h4 class="font-medium text-gray-900 mb-4">Status Management</h4>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Benefit Received -->
                                    <div>
                                        <x-input-label for="benefit_received_at" :value="__('Benefit Received Date')" />
                                        @php
                                            $lastReceived = $beneficiary->distributions()
                                                ->whereNotNull('received_date')
                                                ->orderBy('received_date', 'desc')
                                                ->first();
                                        @endphp
                                        <input type="datetime-local" id="benefit_received_at" name="benefit_received_at" 
                                               value="{{ old('benefit_received_at', $lastReceived?->received_date?->format('Y-m-d\TH:i')) }}"
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <x-input-error :messages="$errors->get('benefit_received_at')" class="mt-2" />
                                        <p class="mt-1 text-sm text-gray-500">Leave empty if benefit has not been received yet.</p>
                                    </div>

                                    <!-- Verification -->
                                    @can('distributions.verify')
                                        <div>
                                            <x-input-label for="verified_at" :value="__('Verification Date')" />
                                            <input type="datetime-local" id="verified_at" name="verified_at" 
                                                   value="{{ old('verified_at', $beneficiary->verified_at?->format('Y-m-d\TH:i')) }}"
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <x-input-error :messages="$errors->get('verified_at')" class="mt-2" />
                                            <p class="mt-1 text-sm text-gray-500">Leave empty if not yet verified.</p>
                                        </div>
                                    @endcan
                                </div>
                            </div>
                        @endcan

                        <!-- Submit Buttons -->
                        <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                            <a href="{{ route('beneficiaries.show', $beneficiary) }}" 
                               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Registration
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Danger Zone -->
            @can('beneficiaries.delete')
                <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg border-red-200 border">
                    <div class="p-6 bg-red-50">
                        <h3 class="text-lg font-medium text-red-900 mb-4">Danger Zone</h3>
                        <p class="text-sm text-red-700 mb-4">
                            Once you delete this beneficiary registration, there is no going back. This action cannot be undone.
                        </p>
                        
                        <form method="POST" action="{{ route('beneficiaries.destroy', $beneficiary) }}" 
                              onsubmit="return confirm('Are you absolutely sure? This action cannot be undone.')" 
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                Delete Registration
                            </button>
                        </form>
                    </div>
                </div>
            @endcan
        </div>
    </div>
</x-app-with-sidebar>
