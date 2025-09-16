<x-app-with-sidebar>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Resident Profile</h1>
    </x-slot>

    <div class="p-6 space-y-6">
        <!-- Action Buttons -->
        <div class="flex justify-end space-x-3 mb-4">
            <a href="{{ route('inhabitants.index') }}" class="gov-btn gov-btn-ghost">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to List
            </a>
            @if($inhabitant->has_valid_photo)
                <button onclick="showIDCardModal({{ $inhabitant->id }})" class="gov-btn gov-btn-info">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    View ID Card
                </button>
                
                <!-- Download Dropdown -->
                <div class="relative inline-block">
                    <button onclick="toggleDownloadDropdown()" class="gov-btn gov-btn-success">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download ID Card
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                    <div id="downloadDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg border border-gray-200 z-10">
                        <div class="py-1">
                            <a href="{{ route('inhabitants.generate-id-card', $inhabitant) }}" 
                               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                Download PDF
                            </a>
                            <a href="{{ route('inhabitants.generate-id-card-png', $inhabitant) }}" 
                               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Download PNG Image
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <button onclick="showPhotoRequiredAlert()" class="gov-btn gov-btn-secondary opacity-50 cursor-not-allowed" disabled>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    View ID Card
                </button>
                <button onclick="showPhotoRequiredAlert()" class="gov-btn gov-btn-secondary opacity-50 cursor-not-allowed" disabled>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Download ID Card
                </button>
                <span class="text-sm text-red-600 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Photo required for ID card
                </span>
            @endif
            @can('update', $inhabitant)
                <a href="{{ route('inhabitants.edit', $inhabitant) }}" class="gov-btn gov-btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit
                </a>
            @endcan
        </div>

        <!-- Profile Header -->
        <div class="gov-card">
            <div class="p-6">
                <div class="flex items-start space-x-6">
                    <!-- Photo -->
                    <div class="flex-shrink-0">
                        @if($inhabitant->has_valid_photo)
                            <img src="{{ asset('storage/photos/' . $inhabitant->photo_path) }}" 
                                 alt="{{ $inhabitant->full_name }}"
                                 class="w-32 h-32 rounded-full object-cover border-4 border-white shadow-lg">
                        @else
                            <div class="w-32 h-32 rounded-full bg-gray-300 flex items-center justify-center border-4 border-white shadow-lg">
                                <span class="text-4xl font-bold text-gray-600">
                                    {{ strtoupper(substr($inhabitant->first_name, 0, 1)) }}{{ strtoupper(substr($inhabitant->last_name, 0, 1)) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Basic Info -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">{{ $inhabitant->full_name }}</h2>
                                <p class="text-lg text-gray-600">{{ $inhabitant->age ?? 'N/A' }} years old • {{ ucfirst($inhabitant->gender ?? 'N/A') }}</p>
                                <p class="text-sm text-gray-500">{{ $inhabitant->address }}</p>
                                @if($inhabitant->zone)
                                    <p class="text-sm text-gray-500">Zone {{ $inhabitant->zone }}</p>
                                @endif
                                <p class="text-sm text-gray-500">{{ $inhabitant->barangay?->name }}</p>
                            </div>
                            
                            <!-- Status Badges -->
                            <div class="text-right">
                                @php $statusDisplay = $inhabitant->status_display @endphp
                                <span class="gov-badge gov-badge-{{ $statusDisplay['color'] }} mb-2 block">
                                    {{ $statusDisplay['text'] }}
                                </span>
                                
                                <div class="space-y-1">
                                    @if($inhabitant->is_senior)
                                        <span class="gov-badge gov-badge-blue block">Senior Citizen</span>
                                    @endif
                                    @if($inhabitant->is_4ps)
                                        <span class="gov-badge gov-badge-green block">4Ps Beneficiary</span>
                                    @endif
                                    @if($inhabitant->is_pwd)
                                        <span class="gov-badge gov-badge-purple block">PWD</span>
                                    @endif
                                    @if($inhabitant->is_ip)
                                        <span class="gov-badge gov-badge-accent block">Indigenous Person</span>
                                    @endif
                                    @if($inhabitant->registered_voter)
                                        <span class="gov-badge gov-badge-primary block">Registered Voter</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Personal Information -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="gov-heading text-lg">Personal Information</h3>
                </div>
                <div class="p-6">
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $inhabitant->full_name }}</dd>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Birth Date</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $inhabitant->birth_date ? $inhabitant->birth_date->format('F j, Y') : 'Not specified' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Age</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $inhabitant->age ?? 'N/A' }} years old</dd>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Gender</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($inhabitant->gender ?? 'Not specified') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Civil Status</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($inhabitant->civil_status ?? 'Not specified') }}</dd>
                            </div>
                        </div>

                        @if($inhabitant->blood_type)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Blood Type</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $inhabitant->blood_type }}</dd>
                        </div>
                        @endif

                        <div class="grid grid-cols-2 gap-4">
                            @if($inhabitant->citizenship)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Citizenship</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $inhabitant->citizenship }}</dd>
                            </div>
                            @endif
                            @if($inhabitant->religion)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Religion</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $inhabitant->religion }}</dd>
                            </div>
                            @endif
                        </div>

                        @if($inhabitant->education)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Educational Attainment</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ ucwords(str_replace('_', ' ', $inhabitant->education)) }}</dd>
                        </div>
                        @endif

                        @if($inhabitant->occupation)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Occupation</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $inhabitant->occupation }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>

            <!-- Contact & Address -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="gov-heading text-lg">Contact & Address</h3>
                </div>
                <div class="p-6">
                    <dl class="space-y-4">
                        @if($inhabitant->mobile)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Mobile Number</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $inhabitant->formatted_mobile }}</dd>
                        </div>
                        @endif

                        @if($inhabitant->email)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email Address</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $inhabitant->email }}</dd>
                        </div>
                        @endif

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Complete Address</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ $inhabitant->address }}
                                @if($inhabitant->zone), Zone {{ $inhabitant->zone }}@endif
                                <br>
                                {{ $inhabitant->barangay?->name }}
                            </dd>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Barangay</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $inhabitant->barangay?->name ?? 'Not assigned' }}</dd>
                            </div>
                            @if($inhabitant->zone)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Zone</dt>
                                <dd class="mt-1 text-sm text-gray-900">Zone {{ $inhabitant->zone }}</dd>
                            </div>
                            @endif
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Government Programs & Special Status -->
        @if($inhabitant->is_4ps || $inhabitant->is_pwd || $inhabitant->is_ip || $inhabitant->registered_voter)
        <div class="gov-card">
            <div class="gov-card-header">
                <h3 class="gov-heading text-lg">Government Programs & Special Status</h3>
            </div>
            <div class="p-6">
                <dl class="space-y-4">
                    @if($inhabitant->registered_voter)
                    <div class="flex items-center justify-between">
                        <dt class="text-sm font-medium text-gray-500">Voter Registration</dt>
                        <dd class="gov-badge gov-badge-primary">Registered Voter</dd>
                    </div>
                    @endif

                    @if($inhabitant->is_4ps)
                    <div class="flex items-center justify-between">
                        <dt class="text-sm font-medium text-gray-500">4Ps Program</dt>
                        <dd class="gov-badge gov-badge-green">Beneficiary</dd>
                    </div>
                    @endif

                    @if($inhabitant->is_pwd)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Person with Disability (PWD)</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <span class="gov-badge gov-badge-purple">PWD</span>
                            @if($inhabitant->pwd_type)
                                <span class="ml-2 text-gray-600">- {{ $inhabitant->pwd_type }}</span>
                            @endif
                        </dd>
                    </div>
                    @endif

                    @if($inhabitant->is_ip)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Indigenous Person (IP)</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <span class="gov-badge gov-badge-accent">Indigenous Person</span>
                            @if($inhabitant->ip_tribe)
                                <span class="ml-2 text-gray-600">- {{ $inhabitant->ip_tribe }}</span>
                            @endif
                        </dd>
                    </div>
                    @endif

                    @if($inhabitant->is_senior)
                    <div class="flex items-center justify-between">
                        <dt class="text-sm font-medium text-gray-500">Senior Citizen Status</dt>
                        <dd class="gov-badge gov-badge-blue">Senior Citizen</dd>
                    </div>
                    @endif
                </dl>
            </div>
        </div>
        @endif

        <!-- QR Code & Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- QR Code -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="gov-heading text-lg">QR Code</h3>
                </div>
                <div class="p-6 text-center">
                    <div class="inline-block p-4 bg-white rounded-lg shadow-sm border">
                        {!! $qrCode !!}
                    </div>
                    <p class="mt-3 text-sm text-gray-600">Scan to view resident profile</p>
                    <a href="{{ route('inhabitants.qr-code', $inhabitant) }}" 
                       class="mt-3 gov-btn gov-btn-outline gov-btn-sm">
                        Download QR Code
                    </a>
                </div>
            </div>

            <!-- System Information -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="gov-heading text-lg">System Information</h3>
                </div>
                <div class="p-6">
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Registered</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ $inhabitant->registered_at ? $inhabitant->registered_at->format('F j, Y g:i A') : 'Not specified' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Created By</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $inhabitant->creator?->display_name ?? 'System' }}</dd>
                        </div>

                        @if($inhabitant->updater)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Last Updated By</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $inhabitant->updater->display_name }}</dd>
                        </div>
                        @endif

                        <div>
                            <dt class="text-sm font-medium text-gray-500">Record Created</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $inhabitant->created_at->format('F j, Y g:i A') }}</dd>
                        </div>

                        @if($inhabitant->updated_at != $inhabitant->created_at)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Last Modified</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $inhabitant->updated_at->format('F j, Y g:i A') }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        @if($inhabitant->notes)
        <!-- Notes -->
        <div class="gov-card">
            <div class="gov-card-header">
                <h3 class="gov-heading text-lg">Notes</h3>
            </div>
            <div class="p-6">
                <p class="text-gray-700">{{ $inhabitant->notes }}</p>
            </div>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="flex justify-between items-center pt-6 border-t border-gray-200">
            <div class="gov-btn-group">
                @can('update', $inhabitant)
                    <a href="{{ route('inhabitants.edit', $inhabitant) }}" class="gov-btn gov-btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit Profile
                    </a>
                @endcan
                
                <a href="{{ route('inhabitants.qr-code', $inhabitant) }}" class="gov-btn gov-btn-success">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Download QR
                </a>
            </div>

            @can('delete', $inhabitant)
            <form method="POST" action="{{ route('inhabitants.destroy', $inhabitant) }}" 
                  onsubmit="return confirm('Are you sure you want to delete this resident? This action cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="gov-btn gov-btn-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Delete
                </button>
            </form>
            @endcan
        </div>
    </div>

    <!-- ID Card Modal -->
    <div id="idCardModal" class="fixed inset-0 overflow-y-auto h-full w-full hidden z-50 flex items-center justify-center" style="background-color: rgba(255, 255, 255, 0.8);">
        <div class="relative mx-auto p-5 border w-11/12 max-w-4xl shadow-2xl rounded-lg bg-white transform transition-all duration-300 ease-in-out">
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-3 border-b">
                <h3 class="text-lg font-semibold text-gray-900">Resident ID Card Preview</h3>
                <button onclick="closeIDCardModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="py-4">
                <!-- Card Flip Toggle -->
                <div class="text-center mb-4">
                    <button id="flipCardBtn" class="gov-btn gov-btn-secondary" onclick="flipCard()">
                        <span id="flipCardText">View Back</span>
                    </button>
                </div>

                <div id="idCardLoading" class="text-center py-8">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <p class="mt-2 text-gray-600">Loading ID card preview...</p>
                </div>

                <div id="idCardContent" class="hidden">
                    <!-- ID Card Preview will be loaded here -->
                </div>

                <div id="idCardError" class="hidden text-center py-8">
                    <div class="text-red-600 mb-2">
                        <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <p class="text-gray-600" id="idCardErrorMessage">Failed to load ID card preview</p>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end pt-3 border-t space-x-3">
                <button onclick="closeIDCardModal()" class="gov-btn gov-btn-ghost">Close</button>
                <a id="downloadIDCardBtn" href="#" class="gov-btn gov-btn-success hidden">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Download PDF
                </a>
            </div>
        </div>
    </div>

<style>
    .id-card-preview {
        width: 3.375in;
        height: 2.125in;
        margin: 0 auto;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        border: 2px solid #1e40af;
        color: #1f2937;
        font-family: 'Times New Roman', serif;
        position: relative;
    }

    .id-card-header {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%);
        padding: 8px;
        text-align: center;
        position: relative;
        color: white;
        height: 0.7in;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .id-card-header h1 {
        font-size: 11px;
        font-weight: bold;
        margin: 0;
        line-height: 1.1;
    }

    .id-card-header h2 {
        font-size: 9px;
        margin: 2px 0 0 0;
        opacity: 0.9;
        line-height: 1.1;
    }

    .manila-logo-header {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        width: 35px;
        height: 35px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .manila-logo-header img {
        width: 25px;
        height: 25px;
        object-fit: contain;
    }

    .id-card-body {
        padding: 12px;
        display: flex;
        gap: 12px;
        background: white;
        height: 1.3in;
        font-size: 10px;
    }

    .id-card-photo {
        flex-shrink: 0;
        width: 1.0in;
    }

    .id-card-photo img {
        width: 100%;
        height: 1.2in;
        object-fit: cover;
        border-radius: 6px;
        border: 2px solid #1e40af;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);
    }

    .id-card-photo-placeholder {
        width: 100%;
        height: 1.2in;
        background: #f3f4f6;
        border-radius: 6px;
        border: 2px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #9ca3af;
    }

    .id-card-info {
        flex: 1;
        min-width: 0;
    }

    .id-card-name {
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 4px;
        color: #1e40af;
        letter-spacing: 0.3px;
        line-height: 1.2;
    }

    .id-card-number {
        font-size: 9px;
        font-weight: 600;
        letter-spacing: 0.8px;
        margin-bottom: 8px;
        color: #6b7280;
        background: #f3f4f6;
        padding: 3px 6px;
        border-radius: 3px;
        display: inline-block;
        font-family: 'Courier New', monospace;
    }

    .id-card-details {
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 3px 8px;
        font-size: 10px;
        color: #374151;
        line-height: 1.3;
    }

    .id-card-label {
        font-weight: 600;
        color: #6b7280;
    }

    .id-card-badges {
        position: absolute;
        top: 6px;
        right: 6px;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .id-card-badge {
        font-size: 7px;
        padding: 2px 4px;
        border-radius: 3px;
        text-align: center;
        font-weight: bold;
        line-height: 1;
    }

    .id-card-badge.senior {
        background: #fbbf24;
        color: #92400e;
    }

    .id-card-badge.pwd {
        background: #60a5fa;
        color: #1e3a8a;
    }

    .id-card-badge.fourps {
        background: #34d399;
        color: #065f46;
    }

    .id-card-badge.voter {
        background: #a78bfa;
        color: #4c1d95;
    }

    .id-card-footer {
        padding: 8px 12px;
        background: #f8fafc;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: center;
        font-size: 7px;
        color: #6b7280;
        min-height: 0.2in;
    }

    .id-card-footer-center {
        display: flex;
        flex-direction: column;
        gap: 1px;
        text-align: center;
    }

    .id-card-footer-label {
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .id-card-footer-value {
        font-family: 'Courier New', monospace;
        font-weight: bold;
        color: #374151;
    }

    .id-card-qr {
        position: absolute;
        bottom: 40px;
        right: 16px;
        width: 60px;
        height: 60px;
        background: white;
        border-radius: 6px;
        padding: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .id-card-qr img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    /* Back Side Styles */
    .id-card-body-back {
        padding: 12px;
        display: flex;
        gap: 12px;
        background: white;
        height: 1.425in;
        font-size: 10px;
    }

    .id-card-back-left {
        flex: 1;
    }

    .id-card-back-right {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 1.0in;
    }

    .id-card-qr-back {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
    }

    .id-card-qr-back img {
        width: 80px;
        height: 80px;
        border-radius: 4px;
        border: 1px solid #e5e7eb;
    }

    .qr-label {
        font-size: 8px;
        color: #6b7280;
        text-align: center;
        font-weight: 600;
    }

    .id-card-footer {
        position: absolute;
        bottom: 16px;
        left: 20px;
        font-size: 10px;
        opacity: 0.8;
    }

    .modal-id-card-container {
        position: relative;
        background: #f9fafb;
        padding: 20px;
        border-radius: 8px;
    }
</style>

<script>
    // Define functions immediately - not using push directive
    console.log('ID Card JavaScript loading...');
    
    window.showPhotoRequiredAlert = function() {
        alert('A photo is required to generate an ID card. Please edit this resident\'s profile and upload a photo first.');
    };

    window.showIDCardModal = function(inhabitantId) {
        console.log('showIDCardModal called with ID:', inhabitantId);
        const modal = document.getElementById('idCardModal');
        
        if (!modal) {
            console.error('ID Card modal not found');
            alert('ID Card modal not found on page');
            return;
        }
        const loading = document.getElementById('idCardLoading');
        const content = document.getElementById('idCardContent');
        const error = document.getElementById('idCardError');
        const downloadBtn = document.getElementById('downloadIDCardBtn');

        // Show modal and loading state
        modal.classList.remove('hidden');
        loading.classList.remove('hidden');
        content.classList.add('hidden');
        error.classList.add('hidden');
        downloadBtn.classList.add('hidden');

        // Fetch ID card data
        fetch(`/inhabitants/${inhabitantId}/id-card-data`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            credentials: 'same-origin'
        })
            .then(response => {
                console.log('Response status:', response.status, response.statusText);
                if (!response.ok) {
                    return response.json().then(data => {
                        console.log('Error response data:', data);
                        throw new Error(data.message || `HTTP ${response.status}: ${response.statusText}`);
                    }).catch(() => {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                loading.classList.add('hidden');
                
                if (data.success) {
                    renderIDCard(data);
                    content.classList.remove('hidden');
                    
                    // Set download link
                    downloadBtn.href = `/inhabitants/${inhabitantId}/generate-id-card`;
                    downloadBtn.classList.remove('hidden');
                } else {
                    showError(data.error || 'Failed to load ID card data');
                }
            })
            .catch(err => {
                loading.classList.add('hidden');
                showError(`Error loading ID card: ${err.message}`);
                console.error('ID Card loading error:', err);
            });
    };

    window.renderIDCard = function(data) {
        const content = document.getElementById('idCardContent');
        const { inhabitant, cardData, qrCode, photo } = data;
        
        // Debug QR code
        console.log('QR Code data:', qrCode);
        console.log('Full data received:', data);

        content.innerHTML = `
            <div class="modal-id-card-container">
                <!-- Front Side -->
                <div id="idCardFront" class="id-card-preview">
                    <!-- Badges -->
                    <div class="id-card-badges">
                        ${cardData.is_senior ? '<div class="id-card-badge senior">SENIOR</div>' : ''}
                        ${cardData.is_pwd ? '<div class="id-card-badge pwd">PWD</div>' : ''}
                        ${cardData.is_4ps ? '<div class="id-card-badge fourps">4Ps</div>' : ''}
                        ${cardData.registered_voter ? '<div class="id-card-badge voter">VOTER</div>' : ''}
                    </div>

                    <!-- Header -->
                    <div class="id-card-header">
                        <div class="manila-logo-header">
                            <img src="{{ asset('images/Barangay.svg') }}" alt="Barangay Logo">
                        </div>
                        <h1>REPUBLIC OF THE PHILIPPINES</h1>
                        <h1>CITY OF MANILA</h1>
                        <h2>BARANGAY ${(inhabitant.barangay?.name || 'UNKNOWN').toUpperCase()}</h2>
                        <h2>RESIDENT IDENTIFICATION CARD</h2>
                    </div>

                    <!-- Body -->
                    <div class="id-card-body">
                        <!-- Photo -->
                        <div class="id-card-photo">
                            ${photo.has_photo && !photo.placeholder 
                                ? `<img src="${photo.url}" alt="Photo">`
                                : '<div class="id-card-photo-placeholder">📷</div>'
                            }
                        </div>

                        <!-- Information -->
                        <div class="id-card-info">
                            <div class="id-card-name">${cardData.full_name.toUpperCase()}</div>
                            <div class="id-card-number">${cardData.card_number}</div>
                            
                            <div class="id-card-details">
                                <div class="id-card-label">Birth Date:</div>
                                <div>${cardData.birth_date}</div>
                                
                                <div class="id-card-label">Age:</div>
                                <div>${cardData.age} years</div>
                                
                                <div class="id-card-label">Gender:</div>
                                <div>${cardData.gender}</div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Back Side -->
                <div id="idCardBack" class="id-card-preview hidden">
                    <!-- Header -->
                    <div class="id-card-header">
                        <div class="manila-logo-header">
                            <img src="{{ asset('images/Barangay.svg') }}" alt="Barangay Logo">
                        </div>
                        <h1>ADDITIONAL INFORMATION</h1>
                        <h2>RESIDENT IDENTIFICATION CARD</h2>
                    </div>

                    <!-- Body -->
                    <div class="id-card-body-back">
                        <div class="id-card-back-left">
                            <div class="id-card-details">
                                <div class="id-card-label">Blood Type:</div>
                                <div>${cardData.blood_type || 'N/A'}</div>
                                
                                <div class="id-card-label">Civil Status:</div>
                                <div>${cardData.civil_status || 'N/A'}</div>
                                
                                <div class="id-card-label">Mobile:</div>
                                <div>${cardData.mobile || 'N/A'}</div>
                                
                                <div class="id-card-label">Address:</div>
                                <div>${cardData.address}${cardData.zone ? ', Zone ' + cardData.zone : ''}</div>
                                
                                <div class="id-card-label">Barangay:</div>
                                <div>${cardData.barangay}</div>
                            </div>
                        </div>
                        
                        <div class="id-card-back-right">
                            <!-- QR Code -->
                            ${qrCode && qrCode.content ? `
                                <div class="id-card-qr-back">
                                    <img src="data:image/svg+xml;base64,${qrCode.content}" alt="Verification QR Code" style="width: 100px; height: 100px; border: 1px solid #ccc; border-radius: 4px;" 
                                         onerror="this.src='data:image/png;base64,${qrCode.content}'">
                                    <div class="qr-label">Scan to Verify</div>
                                </div>
                            ` : `
                                <div class="id-card-qr-back">
                                    <div style="width: 100px; height: 100px; border: 2px dashed #ccc; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #999; font-size: 8px; text-align: center; flex-direction: column;">
                                        <div>QR CODE</div>
                                        ${qrCode && qrCode.error ? `<div style="font-size: 6px; color: #f87171; margin-top: 4px;">Error</div>` : ''}
                                    </div>
                                    <div class="qr-label">Scan to Verify</div>
                                </div>
                            `}
                        </div>
                    </div>

                </div>
                
                <div class="text-center mt-4 text-sm text-gray-600">
                    <p><strong>Preview Only</strong> - This is how the ID card will appear when printed</p>
                    <p>Click "Download PDF" to get the official printable version</p>
                </div>
            </div>
        `;
    };

    // Global variables for card flipping
    window.cardDataGlobal = null;
    window.currentSide = 'front';

    window.flipCard = function() {
        const frontCard = document.getElementById('idCardFront');
        const backCard = document.getElementById('idCardBack');
        const flipText = document.getElementById('flipCardText');
        
        if (!frontCard || !backCard) return;
        
        if (window.currentSide === 'front') {
            frontCard.classList.add('hidden');
            backCard.classList.remove('hidden');
            flipText.textContent = 'View Front';
            window.currentSide = 'back';
        } else {
            backCard.classList.add('hidden');
            frontCard.classList.remove('hidden');
            flipText.textContent = 'View Back';
            window.currentSide = 'front';
        }
    };

    window.showError = function(message) {
        const error = document.getElementById('idCardError');
        const errorMessage = document.getElementById('idCardErrorMessage');
        
        errorMessage.textContent = message;
        error.classList.remove('hidden');
    };

    window.closeIDCardModal = function() {
        const modal = document.getElementById('idCardModal');
        const modalContent = modal.querySelector('div');
        
        // Add fade out animation
        modalContent.style.transform = 'scale(0.95)';
        modalContent.style.opacity = '0';
        
        setTimeout(() => {
            modal.classList.add('hidden');
            // Reset for next time
            modalContent.style.transform = 'scale(1)';
            modalContent.style.opacity = '1';
        }, 200);
    };

    // Close modal when clicking outside
    document.getElementById('idCardModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeIDCardModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('idCardModal');
            if (!modal.classList.contains('hidden')) {
                closeIDCardModal();
            }
        }
    });
    
    // Confirm functions are loaded
    console.log('showIDCardModal function defined:', typeof window.showIDCardModal);

    // Download dropdown functionality
    window.toggleDownloadDropdown = function() {
        const dropdown = document.getElementById('downloadDropdown');
        dropdown.classList.toggle('hidden');
    };

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('downloadDropdown');
        const button = e.target.closest('button[onclick="toggleDownloadDropdown()"]');
        
        if (!button && dropdown && !dropdown.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
</script>

</x-app-with-sidebar>
