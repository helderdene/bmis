<x-app-with-sidebar>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Add New Resident</h1>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('inhabitants.store') }}" method="POST" enctype="multipart/form-data" id="inhabitant-form">
            @csrf

            <!-- Personal Information Section -->
            <div class="gov-card mb-6">
                <div class="gov-card-header">
                    <h3 class="gov-heading text-lg">Personal Information</h3>
                    <p class="text-sm text-gray-600 mt-1">Enter the resident's basic personal details</p>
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
                                                <span>Upload a photo</span>
                                                <input id="photo" name="photo" type="file" class="sr-only" accept="image/*">
                                            </label>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                    </div>
                                    
                                    <!-- Preview Area (initially hidden) -->
                                    <div id="photo-preview" class="hidden">
                                        <img id="preview-image" src="" alt="Preview" class="mx-auto h-32 w-32 object-cover rounded-lg border-2 border-gray-300">
                                        <div class="mt-2">
                                            <p id="file-name" class="text-sm text-gray-700 font-medium"></p>
                                            <p id="file-size" class="text-xs text-gray-500"></p>
                                            <button type="button" id="remove-photo" class="mt-2 text-sm text-red-600 hover:text-red-800 font-medium">
                                                Remove Photo
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Upload Progress (initially hidden) -->
                                    <div id="upload-progress" class="hidden">
                                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-gov-primary-600 mx-auto"></div>
                                        <p class="mt-2 text-sm text-gray-600">Processing image...</p>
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
                            <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" 
                                   class="gov-input @error('first_name') border-red-500 @enderror" required>
                            @error('first_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Middle Name -->
                        <div>
                            <label for="middle_name" class="gov-label">Middle Name</label>
                            <input type="text" name="middle_name" id="middle_name" value="{{ old('middle_name') }}" 
                                   class="gov-input @error('middle_name') border-red-500 @enderror">
                            @error('middle_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Last Name -->
                        <div>
                            <label for="last_name" class="gov-label">Last Name <span class="text-red-500">*</span></label>
                            <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" 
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
                                <option value="Jr." {{ old('suffix') == 'Jr.' ? 'selected' : '' }}>Jr.</option>
                                <option value="Sr." {{ old('suffix') == 'Sr.' ? 'selected' : '' }}>Sr.</option>
                                <option value="II" {{ old('suffix') == 'II' ? 'selected' : '' }}>II</option>
                                <option value="III" {{ old('suffix') == 'III' ? 'selected' : '' }}>III</option>
                                <option value="IV" {{ old('suffix') == 'IV' ? 'selected' : '' }}>IV</option>
                            </select>
                            @error('suffix')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Birth Date -->
                        <div>
                            <label for="birth_date" class="gov-label">Birth Date <span class="text-red-500">*</span></label>
                            <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date') }}" 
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
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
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
                                <option value="single" {{ old('civil_status') == 'single' ? 'selected' : '' }}>Single</option>
                                <option value="married" {{ old('civil_status') == 'married' ? 'selected' : '' }}>Married</option>
                                <option value="divorced" {{ old('civil_status') == 'divorced' ? 'selected' : '' }}>Divorced</option>
                                <option value="widowed" {{ old('civil_status') == 'widowed' ? 'selected' : '' }}>Widowed</option>
                                <option value="separated" {{ old('civil_status') == 'separated' ? 'selected' : '' }}>Separated</option>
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
                                <option value="A+" {{ old('blood_type') == 'A+' ? 'selected' : '' }}>A+</option>
                                <option value="A-" {{ old('blood_type') == 'A-' ? 'selected' : '' }}>A-</option>
                                <option value="B+" {{ old('blood_type') == 'B+' ? 'selected' : '' }}>B+</option>
                                <option value="B-" {{ old('blood_type') == 'B-' ? 'selected' : '' }}>B-</option>
                                <option value="AB+" {{ old('blood_type') == 'AB+' ? 'selected' : '' }}>AB+</option>
                                <option value="AB-" {{ old('blood_type') == 'AB-' ? 'selected' : '' }}>AB-</option>
                                <option value="O+" {{ old('blood_type') == 'O+' ? 'selected' : '' }}>O+</option>
                                <option value="O-" {{ old('blood_type') == 'O-' ? 'selected' : '' }}>O-</option>
                            </select>
                            @error('blood_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            <!-- Contact Information Section -->
            <div class="gov-card mb-6">
                <div class="gov-card-header">
                    <h3 class="gov-heading text-lg">Contact Information</h3>
                    <p class="text-sm text-gray-600 mt-1">Provide contact details</p>
                </div>
                <div class="p-6">
                    <div class="gov-form-grid">
                        <!-- Mobile -->
                        <div>
                            <label for="mobile" class="gov-label">Mobile Number</label>
                            <input type="tel" name="mobile" id="mobile" value="{{ old('mobile') }}" 
                                   class="gov-input @error('mobile') border-red-500 @enderror" 
                                   placeholder="09123456789">
                            @error('mobile')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="gov-label">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" 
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
                                    <option value="{{ $barangay->id }}" {{ old('barangay_id') == $barangay->id ? 'selected' : '' }}>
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
                            <input type="hidden" name="barangay_id" value="{{ $barangays->first()->id ?? '' }}">
                        </div>
                        @endif

                        <!-- Zone -->
                        <div>
                            <label for="zone" class="gov-label">Zone</label>
                            <select name="zone" id="zone" class="gov-input @error('zone') border-red-500 @enderror">
                                <option value="">Select Zone</option>
                                @for($i = 1; $i <= 10; $i++)
                                    <option value="{{ $i }}" {{ old('zone') == $i ? 'selected' : '' }}>Zone {{ $i }}</option>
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
                                      placeholder="Complete home address" required>{{ old('address') }}</textarea>
                            @error('address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            <!-- Government Programs & Status Section -->
            <div class="gov-card mb-6">
                <div class="gov-card-header">
                    <h3 class="gov-heading text-lg">Government Programs & Status</h3>
                    <p class="text-sm text-gray-600 mt-1">Select applicable government programs and benefits</p>
                </div>
                <div class="p-6">
                    <div class="gov-form-grid">
                        <!-- Registered Voter -->
                        <div class="flex items-center">
                            <input type="checkbox" name="registered_voter" id="registered_voter" value="1" 
                                   {{ old('registered_voter') ? 'checked' : '' }}
                                   class="rounded border-gov-primary-300 text-gov-primary-600 shadow-sm focus:border-gov-primary-500 focus:ring-gov-primary-500">
                            <label for="registered_voter" class="ml-2 text-sm text-gray-700">Registered Voter</label>
                        </div>

                        <!-- 4Ps Beneficiary -->
                        <div class="flex items-center">
                            <input type="checkbox" name="is_4ps" id="is_4ps" value="1" 
                                   {{ old('is_4ps') ? 'checked' : '' }}
                                   class="rounded border-gov-primary-300 text-gov-primary-600 shadow-sm focus:border-gov-primary-500 focus:ring-gov-primary-500">
                            <label for="is_4ps" class="ml-2 text-sm text-gray-700">4Ps Beneficiary</label>
                        </div>

                        <!-- Person with Disability -->
                        <div class="flex items-center">
                            <input type="checkbox" name="is_pwd" id="is_pwd" value="1" 
                                   {{ old('is_pwd') ? 'checked' : '' }}
                                   class="rounded border-gov-primary-300 text-gov-primary-600 shadow-sm focus:border-gov-primary-500 focus:ring-gov-primary-500">
                            <label for="is_pwd" class="ml-2 text-sm text-gray-700">Person with Disability (PWD)</label>
                        </div>

                        <!-- Indigenous Person -->
                        <div class="flex items-center">
                            <input type="checkbox" name="is_ip" id="is_ip" value="1" 
                                   {{ old('is_ip') ? 'checked' : '' }}
                                   class="rounded border-gov-primary-300 text-gov-primary-600 shadow-sm focus:border-gov-primary-500 focus:ring-gov-primary-500">
                            <label for="is_ip" class="ml-2 text-sm text-gray-700">Indigenous Person (IP)</label>
                        </div>

                        <!-- PWD Type (conditional) -->
                        <div id="pwd_type_field" class="hidden">
                            <label for="pwd_type" class="gov-label">Type of Disability</label>
                            <input type="text" name="pwd_type" id="pwd_type" value="{{ old('pwd_type') }}" 
                                   class="gov-input @error('pwd_type') border-red-500 @enderror">
                            @error('pwd_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- IP Tribe (conditional) -->
                        <div id="ip_tribe_field" class="hidden">
                            <label for="ip_tribe" class="gov-label">Tribe/Indigenous Group</label>
                            <input type="text" name="ip_tribe" id="ip_tribe" value="{{ old('ip_tribe') }}" 
                                   class="gov-input @error('ip_tribe') border-red-500 @enderror">
                            @error('ip_tribe')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information Section -->
            <div class="gov-card mb-6">
                <div class="gov-card-header">
                    <h3 class="gov-heading text-lg">Additional Information</h3>
                    <p class="text-sm text-gray-600 mt-1">Complete the profile with additional details</p>
                </div>
                <div class="p-6">
                    <div class="gov-form-grid">
                        <!-- Citizenship -->
                        <div>
                            <label for="citizenship" class="gov-label">Citizenship</label>
                            <input type="text" name="citizenship" id="citizenship" value="{{ old('citizenship', 'Filipino') }}" 
                                   class="gov-input @error('citizenship') border-red-500 @enderror">
                            @error('citizenship')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Religion -->
                        <div>
                            <label for="religion" class="gov-label">Religion</label>
                            <input type="text" name="religion" id="religion" value="{{ old('religion') }}" 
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
                                <option value="no_formal_education" {{ old('education') == 'no_formal_education' ? 'selected' : '' }}>No Formal Education</option>
                                <option value="elementary_undergraduate" {{ old('education') == 'elementary_undergraduate' ? 'selected' : '' }}>Elementary Undergraduate</option>
                                <option value="elementary_graduate" {{ old('education') == 'elementary_graduate' ? 'selected' : '' }}>Elementary Graduate</option>
                                <option value="high_school_undergraduate" {{ old('education') == 'high_school_undergraduate' ? 'selected' : '' }}>High School Undergraduate</option>
                                <option value="high_school_graduate" {{ old('education') == 'high_school_graduate' ? 'selected' : '' }}>High School Graduate</option>
                                <option value="college_undergraduate" {{ old('education') == 'college_undergraduate' ? 'selected' : '' }}>College Undergraduate</option>
                                <option value="college_graduate" {{ old('education') == 'college_graduate' ? 'selected' : '' }}>College Graduate</option>
                                <option value="post_graduate" {{ old('education') == 'post_graduate' ? 'selected' : '' }}>Post Graduate</option>
                            </select>
                            @error('education')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Occupation -->
                        <div>
                            <label for="occupation" class="gov-label">Occupation</label>
                            <input type="text" name="occupation" id="occupation" value="{{ old('occupation') }}" 
                                   class="gov-input @error('occupation') border-red-500 @enderror">
                            @error('occupation')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div class="gov-form-full">
                            <label for="notes" class="gov-label">Notes</label>
                            <textarea name="notes" id="notes" rows="3" class="gov-input @error('notes') border-red-500 @enderror" 
                                      placeholder="Additional notes or remarks">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="gov-card">
                <div class="p-6">
                    <div class="flex justify-between items-center">
                        <!-- Cancel Button -->
                        <a href="{{ route('inhabitants.index') }}" class="gov-btn gov-btn-ghost">
                            Cancel
                        </a>

                        <!-- Submit Buttons -->
                        <div class="flex space-x-3">
                            <button type="submit" name="action" value="save" class="gov-btn gov-btn-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Save Resident
                            </button>
                            <button type="submit" name="action" value="save_and_add" class="gov-btn gov-btn-success">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Save & Add Another
                            </button>
                        </div>
                    </div>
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

        // Initialize conditional fields based on old values
        if (document.getElementById('is_pwd').checked) {
            document.getElementById('pwd_type_field').classList.remove('hidden');
        }
        if (document.getElementById('is_ip').checked) {
            document.getElementById('ip_tribe_field').classList.remove('hidden');
        }

        // Enhanced Photo Upload Functionality
        const photoInput = document.getElementById('photo');
        const uploadArea = document.getElementById('photo-upload-area');
        const uploadPlaceholder = document.getElementById('upload-placeholder');
        const photoPreview = document.getElementById('photo-preview');
        const uploadProgress = document.getElementById('upload-progress');
        const previewImage = document.getElementById('preview-image');
        const fileName = document.getElementById('file-name');
        const fileSize = document.getElementById('file-size');
        const removePhotoBtn = document.getElementById('remove-photo');

        // File size limit (2MB)
        const MAX_FILE_SIZE = 2 * 1024 * 1024;

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function showUploadProgress() {
            uploadPlaceholder.classList.add('hidden');
            photoPreview.classList.add('hidden');
            uploadProgress.classList.remove('hidden');
        }

        function showPreview(file, dataUrl) {
            uploadPlaceholder.classList.add('hidden');
            uploadProgress.classList.add('hidden');
            photoPreview.classList.remove('hidden');
            
            previewImage.src = dataUrl;
            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);
        }

        function resetUpload() {
            uploadPlaceholder.classList.remove('hidden');
            photoPreview.classList.add('hidden');
            uploadProgress.classList.add('hidden');
            photoInput.value = '';
        }

        function validateFile(file) {
            // Check file type
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                alert('Please select a valid image file (JPG, PNG, or GIF)');
                return false;
            }

            // Check file size
            if (file.size > MAX_FILE_SIZE) {
                alert('File size must be less than 2MB');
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
        removePhotoBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            resetUpload();
        });

        // Form validation
        document.getElementById('inhabitant-form').addEventListener('submit', function(e) {
            // Basic client-side validation for required fields
            const requiredFields = this.querySelectorAll('input[required], select[required]');
            let isValid = true;
            let firstInvalidField = null;

            requiredFields.forEach(field => {
                const value = field.value || '';
                if (!value.trim()) {
                    field.classList.add('border-red-500');
                    isValid = false;
                    if (!firstInvalidField) {
                        firstInvalidField = field;
                    }
                } else {
                    field.classList.remove('border-red-500');
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                if (firstInvalidField) {
                    firstInvalidField.focus();
                    firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    </script>
    @endpush
</x-app-with-sidebar>
