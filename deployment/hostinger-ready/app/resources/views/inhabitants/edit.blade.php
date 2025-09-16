<x-app-with-sidebar>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Edit Resident - {{ $inhabitant->full_name }}</h1>
        </div>
    </x-slot>

    <!-- Navigation Buttons - Top Right -->
    <div class="px-6 pt-6 pb-2">
        <div class="flex justify-end space-x-3 mb-8">
            <a href="{{ route('inhabitants.show', $inhabitant) }}" class="gov-btn gov-btn-ghost">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Profile
            </a>
            <a href="{{ route('inhabitants.index') }}" class="gov-btn gov-btn-outline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                </svg>
                Back to List
            </a>
        </div>
    </div>

    <div class="px-6 pb-6">
        <form action="{{ route('inhabitants.update', $inhabitant) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Personal Information -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="gov-heading text-lg">Personal Information</h3>
                </div>
                <div class="p-6">
                    <div class="gov-form-grid">
                        <!-- Photo Upload -->
                        <div class="gov-form-full">
                            <label for="photo" class="gov-label">Photo</label>
                            <div id="photo-upload-area" class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-gov-primary-400 transition-colors cursor-pointer">
                                <div class="space-y-1 text-center">
                                    <!-- Upload Icon (initially visible) -->
                                    <div id="upload-placeholder">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600 justify-center">
                                            <label for="photo" class="relative cursor-pointer bg-white rounded-md font-medium text-gov-primary-600 hover:text-gov-primary-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-gov-primary-500">
                                                <span>Upload new photo</span>
                                                <input id="photo" name="photo" type="file" class="sr-only" accept="image/*">
                                            </label>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                    </div>

                                    <!-- Current Photo Display (when no new photo selected) -->
                                    <div id="current-photo" class="{{ $inhabitant->photo_path ? '' : 'hidden' }}">
                                        @if($inhabitant->photo_path)
                                            <img src="{{ asset('storage/photos/' . $inhabitant->photo_path) }}" 
                                                 alt="{{ $inhabitant->full_name }}"
                                                 class="mx-auto w-32 h-32 rounded-full object-cover border-2 border-gray-300">
                                            <p class="mt-2 text-sm text-gray-600">Current photo</p>
                                            <button type="button" id="change-photo" class="mt-1 text-xs text-gov-primary-600 hover:text-gov-primary-500">
                                                Click to change photo
                                            </button>
                                        @else
                                            <div class="mx-auto w-32 h-32 rounded-full bg-gray-300 flex items-center justify-center border-2 border-gray-300">
                                                <span class="text-2xl font-bold text-gray-600">
                                                    {{ strtoupper(substr($inhabitant->first_name, 0, 1)) }}{{ strtoupper(substr($inhabitant->last_name, 0, 1)) }}
                                                </span>
                                            </div>
                                            <p class="mt-2 text-sm text-gray-600">No photo uploaded</p>
                                            <button type="button" id="upload-photo" class="mt-1 text-xs text-gov-primary-600 hover:text-gov-primary-500">
                                                Click to upload photo
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Upload Progress (hidden by default) -->
                                    <div id="upload-progress" class="hidden">
                                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-gov-primary-600 mx-auto"></div>
                                        <p class="mt-2 text-sm text-gray-600">Processing photo...</p>
                                    </div>

                                    <!-- Photo Preview (hidden by default) -->
                                    <div id="photo-preview" class="hidden">
                                        <img id="preview-image" src="" alt="Photo preview" 
                                             class="mx-auto w-32 h-32 rounded-full object-cover border-2 border-gray-300">
                                        <div class="mt-2 text-center">
                                            <p id="file-name" class="text-sm font-medium text-gray-900"></p>
                                            <p id="file-size" class="text-xs text-gray-500"></p>
                                            <button type="button" id="remove-photo" class="mt-1 text-xs text-red-600 hover:text-red-800">
                                                Remove photo
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @error('photo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- First Name -->
                        <div>
                            <label for="first_name" class="gov-label">First Name <span class="text-red-500">*</span></label>
                            <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $inhabitant->first_name) }}" 
                                   class="gov-input @error('first_name') border-red-500 @enderror" required>
                            @error('first_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Middle Name -->
                        <div>
                            <label for="middle_name" class="gov-label">Middle Name</label>
                            <input type="text" name="middle_name" id="middle_name" value="{{ old('middle_name', $inhabitant->middle_name) }}" 
                                   class="gov-input @error('middle_name') border-red-500 @enderror">
                            @error('middle_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Last Name -->
                        <div>
                            <label for="last_name" class="gov-label">Last Name <span class="text-red-500">*</span></label>
                            <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $inhabitant->last_name) }}" 
                                   class="gov-input @error('last_name') border-red-500 @enderror" required>
                            @error('last_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Suffix -->
                        <div>
                            <label for="suffix" class="gov-label">Suffix</label>
                            <select name="suffix" id="suffix" class="gov-input @error('suffix') border-red-500 @enderror">
                                <option value="">Select Suffix</option>
                                <option value="Jr." {{ old('suffix', $inhabitant->suffix) == 'Jr.' ? 'selected' : '' }}>Jr.</option>
                                <option value="Sr." {{ old('suffix', $inhabitant->suffix) == 'Sr.' ? 'selected' : '' }}>Sr.</option>
                                <option value="II" {{ old('suffix', $inhabitant->suffix) == 'II' ? 'selected' : '' }}>II</option>
                                <option value="III" {{ old('suffix', $inhabitant->suffix) == 'III' ? 'selected' : '' }}>III</option>
                                <option value="IV" {{ old('suffix', $inhabitant->suffix) == 'IV' ? 'selected' : '' }}>IV</option>
                            </select>
                            @error('suffix')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Birth Date -->
                        <div>
                            <label for="birth_date" class="gov-label">Birth Date <span class="text-red-500">*</span></label>
                            <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date', $inhabitant->birth_date?->format('Y-m-d')) }}" 
                                   class="gov-input @error('birth_date') border-red-500 @enderror" required>
                            @error('birth_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Gender -->
                        <div>
                            <label for="gender" class="gov-label">Gender <span class="text-red-500">*</span></label>
                            <select name="gender" id="gender" class="gov-input @error('gender') border-red-500 @enderror" required>
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender', $inhabitant->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', $inhabitant->gender) == 'female' ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('gender')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Civil Status -->
                        <div>
                            <label for="civil_status" class="gov-label">Civil Status</label>
                            <select name="civil_status" id="civil_status" class="gov-input @error('civil_status') border-red-500 @enderror">
                                <option value="">Select Civil Status</option>
                                <option value="single" {{ old('civil_status', $inhabitant->civil_status) == 'single' ? 'selected' : '' }}>Single</option>
                                <option value="married" {{ old('civil_status', $inhabitant->civil_status) == 'married' ? 'selected' : '' }}>Married</option>
                                <option value="divorced" {{ old('civil_status', $inhabitant->civil_status) == 'divorced' ? 'selected' : '' }}>Divorced</option>
                                <option value="widowed" {{ old('civil_status', $inhabitant->civil_status) == 'widowed' ? 'selected' : '' }}>Widowed</option>
                                <option value="separated" {{ old('civil_status', $inhabitant->civil_status) == 'separated' ? 'selected' : '' }}>Separated</option>
                            </select>
                            @error('civil_status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Blood Type -->
                        <div>
                            <label for="blood_type" class="gov-label">Blood Type</label>
                            <select name="blood_type" id="blood_type" class="gov-input @error('blood_type') border-red-500 @enderror">
                                <option value="">Select Blood Type</option>
                                <option value="A+" {{ old('blood_type', $inhabitant->blood_type) == 'A+' ? 'selected' : '' }}>A+</option>
                                <option value="A-" {{ old('blood_type', $inhabitant->blood_type) == 'A-' ? 'selected' : '' }}>A-</option>
                                <option value="B+" {{ old('blood_type', $inhabitant->blood_type) == 'B+' ? 'selected' : '' }}>B+</option>
                                <option value="B-" {{ old('blood_type', $inhabitant->blood_type) == 'B-' ? 'selected' : '' }}>B-</option>
                                <option value="AB+" {{ old('blood_type', $inhabitant->blood_type) == 'AB+' ? 'selected' : '' }}>AB+</option>
                                <option value="AB-" {{ old('blood_type', $inhabitant->blood_type) == 'AB-' ? 'selected' : '' }}>AB-</option>
                                <option value="O+" {{ old('blood_type', $inhabitant->blood_type) == 'O+' ? 'selected' : '' }}>O+</option>
                                <option value="O-" {{ old('blood_type', $inhabitant->blood_type) == 'O-' ? 'selected' : '' }}>O-</option>
                            </select>
                            @error('blood_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact & Address Information -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="gov-heading text-lg">Contact & Address Information</h3>
                </div>
                <div class="p-6">
                    <div class="gov-form-grid">
                        <!-- Mobile -->
                        <div>
                            <label for="mobile" class="gov-label">Mobile Number</label>
                            <input type="tel" name="mobile" id="mobile" value="{{ old('mobile', $inhabitant->mobile) }}" 
                                   class="gov-input @error('mobile') border-red-500 @enderror" 
                                   placeholder="09123456789">
                            @error('mobile')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="gov-label">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $inhabitant->email) }}" 
                                   class="gov-input @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Barangay -->
                        @if(Auth::user()->hasRole(['admin', 'super_admin']) && $barangays->count() > 1)
                        <div>
                            <label for="barangay_id" class="gov-label">Barangay <span class="text-red-500">*</span></label>
                            <select name="barangay_id" id="barangay_id" class="gov-input @error('barangay_id') border-red-500 @enderror" required>
                                <option value="">Select Barangay</option>
                                @foreach($barangays as $barangay)
                                    <option value="{{ $barangay->id }}" {{ old('barangay_id', $inhabitant->barangay_id) == $barangay->id ? 'selected' : '' }}>
                                        {{ $barangay->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('barangay_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        @else
                        <div>
                            <label class="gov-label">Barangay</label>
                            <div class="gov-input bg-gray-50">{{ $barangays->first()->name ?? 'Not assigned' }}</div>
                            <input type="hidden" name="barangay_id" value="{{ $barangays->first()->id ?? $inhabitant->barangay_id }}">
                        </div>
                        @endif

                        <!-- Zone -->
                        <div>
                            <label for="zone" class="gov-label">Zone</label>
                            <select name="zone" id="zone" class="gov-input @error('zone') border-red-500 @enderror">
                                <option value="">Select Zone</option>
                                @for($i = 1; $i <= 10; $i++)
                                    <option value="{{ $i }}" {{ old('zone', $inhabitant->zone) == $i ? 'selected' : '' }}>Zone {{ $i }}</option>
                                @endfor
                            </select>
                            @error('zone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div class="gov-form-full">
                            <label for="address" class="gov-label">Address <span class="text-red-500">*</span></label>
                            <textarea name="address" id="address" rows="3" class="gov-input @error('address') border-red-500 @enderror" 
                                      placeholder="House number, street, subdivision" required>{{ old('address', $inhabitant->address) }}</textarea>
                            @error('address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Government Programs & Status -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="gov-heading text-lg">Government Programs & Status</h3>
                </div>
                <div class="p-6">
                    <div class="gov-form-grid">
                        <!-- Registered Voter -->
                        <div class="flex items-center">
                            <input type="checkbox" name="registered_voter" id="registered_voter" value="1" 
                                   {{ old('registered_voter', $inhabitant->registered_voter) ? 'checked' : '' }}
                                   class="rounded border-gov-primary-300 text-gov-primary-600 shadow-sm focus:border-gov-primary-500 focus:ring-gov-primary-500">
                            <label for="registered_voter" class="ml-2 text-sm text-gray-700">Registered Voter</label>
                        </div>

                        <!-- 4Ps Beneficiary -->
                        <div class="flex items-center">
                            <input type="checkbox" name="is_4ps" id="is_4ps" value="1" 
                                   {{ old('is_4ps', $inhabitant->is_4ps) ? 'checked' : '' }}
                                   class="rounded border-gov-primary-300 text-gov-primary-600 shadow-sm focus:border-gov-primary-500 focus:ring-gov-primary-500">
                            <label for="is_4ps" class="ml-2 text-sm text-gray-700">4Ps Beneficiary</label>
                        </div>

                        <!-- Person with Disability -->
                        <div class="flex items-center">
                            <input type="checkbox" name="is_pwd" id="is_pwd" value="1" 
                                   {{ old('is_pwd', $inhabitant->is_pwd) ? 'checked' : '' }}
                                   class="rounded border-gov-primary-300 text-gov-primary-600 shadow-sm focus:border-gov-primary-500 focus:ring-gov-primary-500">
                            <label for="is_pwd" class="ml-2 text-sm text-gray-700">Person with Disability (PWD)</label>
                        </div>

                        <!-- Indigenous Person -->
                        <div class="flex items-center">
                            <input type="checkbox" name="is_ip" id="is_ip" value="1" 
                                   {{ old('is_ip', $inhabitant->is_ip) ? 'checked' : '' }}
                                   class="rounded border-gov-primary-300 text-gov-primary-600 shadow-sm focus:border-gov-primary-500 focus:ring-gov-primary-500">
                            <label for="is_ip" class="ml-2 text-sm text-gray-700">Indigenous Person (IP)</label>
                        </div>

                        <!-- PWD Type (conditional) -->
                        <div id="pwd_type_field" class="{{ old('is_pwd', $inhabitant->is_pwd) ? '' : 'hidden' }}">
                            <label for="pwd_type" class="gov-label">Type of Disability</label>
                            <input type="text" name="pwd_type" id="pwd_type" value="{{ old('pwd_type', $inhabitant->pwd_type) }}" 
                                   class="gov-input @error('pwd_type') border-red-500 @enderror">
                            @error('pwd_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- IP Tribe (conditional) -->
                        <div id="ip_tribe_field" class="{{ old('is_ip', $inhabitant->is_ip) ? '' : 'hidden' }}">
                            <label for="ip_tribe" class="gov-label">Tribe/Indigenous Group</label>
                            <input type="text" name="ip_tribe" id="ip_tribe" value="{{ old('ip_tribe', $inhabitant->ip_tribe) }}" 
                                   class="gov-input @error('ip_tribe') border-red-500 @enderror">
                            @error('ip_tribe')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="gov-heading text-lg">Additional Information</h3>
                </div>
                <div class="p-6">
                    <div class="gov-form-grid">
                        <!-- Citizenship -->
                        <div>
                            <label for="citizenship" class="gov-label">Citizenship</label>
                            <input type="text" name="citizenship" id="citizenship" value="{{ old('citizenship', $inhabitant->citizenship ?? 'Filipino') }}" 
                                   class="gov-input @error('citizenship') border-red-500 @enderror">
                            @error('citizenship')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Religion -->
                        <div>
                            <label for="religion" class="gov-label">Religion</label>
                            <input type="text" name="religion" id="religion" value="{{ old('religion', $inhabitant->religion) }}" 
                                   class="gov-input @error('religion') border-red-500 @enderror">
                            @error('religion')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Education -->
                        <div>
                            <label for="education" class="gov-label">Educational Attainment</label>
                            <select name="education" id="education" class="gov-input @error('education') border-red-500 @enderror">
                                <option value="">Select Education Level</option>
                                <option value="no_formal_education" {{ old('education', $inhabitant->education) == 'no_formal_education' ? 'selected' : '' }}>No Formal Education</option>
                                <option value="elementary_undergraduate" {{ old('education', $inhabitant->education) == 'elementary_undergraduate' ? 'selected' : '' }}>Elementary Undergraduate</option>
                                <option value="elementary_graduate" {{ old('education', $inhabitant->education) == 'elementary_graduate' ? 'selected' : '' }}>Elementary Graduate</option>
                                <option value="high_school_undergraduate" {{ old('education', $inhabitant->education) == 'high_school_undergraduate' ? 'selected' : '' }}>High School Undergraduate</option>
                                <option value="high_school_graduate" {{ old('education', $inhabitant->education) == 'high_school_graduate' ? 'selected' : '' }}>High School Graduate</option>
                                <option value="college_undergraduate" {{ old('education', $inhabitant->education) == 'college_undergraduate' ? 'selected' : '' }}>College Undergraduate</option>
                                <option value="college_graduate" {{ old('education', $inhabitant->education) == 'college_graduate' ? 'selected' : '' }}>College Graduate</option>
                                <option value="post_graduate" {{ old('education', $inhabitant->education) == 'post_graduate' ? 'selected' : '' }}>Post Graduate</option>
                            </select>
                            @error('education')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Occupation -->
                        <div>
                            <label for="occupation" class="gov-label">Occupation</label>
                            <input type="text" name="occupation" id="occupation" value="{{ old('occupation', $inhabitant->occupation) }}" 
                                   class="gov-input @error('occupation') border-red-500 @enderror">
                            @error('occupation')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div class="gov-form-full">
                            <label for="notes" class="gov-label">Notes</label>
                            <textarea name="notes" id="notes" rows="3" class="gov-input @error('notes') border-red-500 @enderror" 
                                      placeholder="Additional notes or remarks">{{ old('notes', $inhabitant->notes) }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                <a href="{{ route('inhabitants.show', $inhabitant) }}" class="gov-btn gov-btn-ghost">
                    Cancel
                </a>
                <div class="gov-btn-group">
                    <button type="submit" class="gov-btn gov-btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Update Resident
                    </button>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        // Show/hide conditional fields
        document.getElementById('is_pwd').addEventListener('change', function() {
            const pwdTypeField = document.getElementById('pwd_type_field');
            if (this.checked) {
                pwdTypeField.classList.remove('hidden');
            } else {
                pwdTypeField.classList.add('hidden');
                document.getElementById('pwd_type').value = '';
            }
        });

        document.getElementById('is_ip').addEventListener('change', function() {
            const ipTribeField = document.getElementById('ip_tribe_field');
            if (this.checked) {
                ipTribeField.classList.remove('hidden');
            } else {
                ipTribeField.classList.add('hidden');
                document.getElementById('ip_tribe').value = '';
            }
        });

        // Enhanced Photo Upload Functionality
        const photoInput = document.getElementById('photo');
        const uploadArea = document.getElementById('photo-upload-area');
        const uploadPlaceholder = document.getElementById('upload-placeholder');
        const currentPhoto = document.getElementById('current-photo');
        const photoPreview = document.getElementById('photo-preview');
        const uploadProgress = document.getElementById('upload-progress');
        const previewImage = document.getElementById('preview-image');
        const fileName = document.getElementById('file-name');
        const fileSize = document.getElementById('file-size');
        const removePhotoBtn = document.getElementById('remove-photo');
        const changePhotoBtn = document.getElementById('change-photo');
        const uploadPhotoBtn = document.getElementById('upload-photo');

        // File size limit (2MB)
        const MAX_FILE_SIZE = 2 * 1024 * 1024;

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function showUploadProgress() {
            uploadPlaceholder.classList.add('hidden');
            currentPhoto.classList.add('hidden');
            photoPreview.classList.add('hidden');
            uploadProgress.classList.remove('hidden');
        }

        function showPreview(file, dataUrl) {
            uploadPlaceholder.classList.add('hidden');
            currentPhoto.classList.add('hidden');
            uploadProgress.classList.add('hidden');
            photoPreview.classList.remove('hidden');

            previewImage.src = dataUrl;
            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);
        }

        function resetUpload() {
            uploadPlaceholder.classList.add('hidden');
            uploadProgress.classList.add('hidden');
            photoPreview.classList.add('hidden');
            currentPhoto.classList.remove('hidden');
            
            photoInput.value = '';
        }

        function showUploadPlaceholder() {
            uploadPlaceholder.classList.remove('hidden');
            currentPhoto.classList.add('hidden');
            photoPreview.classList.add('hidden');
            uploadProgress.classList.add('hidden');
        }

        // Initialize display based on current state
        if (currentPhoto && !currentPhoto.classList.contains('hidden')) {
            // Has existing photo, show current photo
            uploadPlaceholder.classList.add('hidden');
        } else {
            // No existing photo, show upload placeholder
            showUploadPlaceholder();
        }

        function validateFile(file) {
            // Check file size
            if (file.size > MAX_FILE_SIZE) {
                alert('Photo size cannot exceed 2MB. Please choose a smaller file.');
                return false;
            }

            // Check file type
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                alert('Please select a valid image file (JPEG, PNG, GIF, or WebP).');
                return false;
            }

            return true;
        }

        function processFile(file) {
            if (!validateFile(file)) {
                resetUpload();
                return;
            }

            showUploadProgress();

            const reader = new FileReader();
            reader.onload = function(e) {
                setTimeout(() => {
                    showPreview(file, e.target.result);
                }, 500); // Small delay to show progress
            };
            reader.onerror = function() {
                alert('Error reading file');
                resetUpload();
            };
            reader.readAsDataURL(file);
        }

        // File input change event
        photoInput.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                processFile(e.target.files[0]);
            }
        });

        // Drag and drop functionality
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            e.stopPropagation();
            uploadArea.classList.add('border-gov-primary-500', 'bg-gov-primary-50');
        });

        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            e.stopPropagation();
            uploadArea.classList.remove('border-gov-primary-500', 'bg-gov-primary-50');
        });

        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            uploadArea.classList.remove('border-gov-primary-500', 'bg-gov-primary-50');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                photoInput.files = files;
                processFile(files[0]);
            }
        });

        // Click to upload
        uploadArea.addEventListener('click', function(e) {
            if (e.target !== photoInput && !photoInput.contains(e.target)) {
                photoInput.click();
            }
        });

        // Remove photo button
        if (removePhotoBtn) {
            removePhotoBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                resetUpload();
            });
        }

        // Change photo button (from current photo display)
        if (changePhotoBtn) {
            changePhotoBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                showUploadPlaceholder();
                photoInput.click();
            });
        }

        // Upload photo button (when no current photo)
        if (uploadPhotoBtn) {
            uploadPhotoBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                photoInput.click();
            });
        }
    </script>
    @endpush
</x-app-with-sidebar>
