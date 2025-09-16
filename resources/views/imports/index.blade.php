<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Import Inhabitants') }}
            </h2>
            <div class="flex space-x-3">
                <a href="{{ route('imports.history') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-history mr-2"></i>Import History
                </a>
                <a href="{{ route('inhabitants.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-users mr-2"></i>View Inhabitants
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Alerts -->
            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Import Instructions -->
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">Before You Import</h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <ul class="list-disc list-inside space-y-1">
                                <li>Download the template file to ensure your data is formatted correctly</li>
                                <li>Required fields: First Name, Last Name, Birth Date</li>
                                <li>Files must be in CSV, XLS, or XLSX format (max 10MB)</li>
                                <li>Large files (>1000 rows) should use background processing</li>
                                <li>Data will be imported to: <strong>{{ $barangay->name ?? 'No Barangay Assigned' }}</strong></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Import Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-xl rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">Upload Import File</h3>
                            <p class="mt-1 text-sm text-gray-600">Select a CSV or Excel file containing inhabitant data</p>
                        </div>

                        <form id="importForm" enctype="multipart/form-data" class="p-6 space-y-6">
                            @csrf

                            <!-- File Upload -->
                            <div>
                                <label for="import_file" class="block text-sm font-medium text-gray-700 mb-2">
                                    Import File <span class="text-red-500">*</span>
                                </label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-gray-400 transition-colors duration-200">
                                    <div id="file-upload-area">
                                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                                        <p class="text-lg text-gray-600 mb-2">Drag and drop your file here, or click to browse</p>
                                        <p class="text-sm text-gray-500">Supports CSV, XLS, XLSX files up to 10MB</p>
                                        <input type="file" id="import_file" name="import_file" accept=".csv,.xls,.xlsx" class="hidden" required>
                                        <button type="button" onclick="document.getElementById('import_file').click()" class="mt-3 inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                            <i class="fas fa-folder-open mr-2"></i>Choose File
                                        </button>
                                    </div>
                                    
                                    <div id="file-selected" class="hidden">
                                        <i class="fas fa-file-excel text-4xl text-green-500 mb-3"></i>
                                        <p class="text-lg text-gray-800 font-medium" id="file-name"></p>
                                        <p class="text-sm text-gray-500" id="file-size"></p>
                                        <button type="button" onclick="clearFile()" class="mt-2 text-red-600 hover:text-red-800 text-sm">
                                            <i class="fas fa-times mr-1"></i>Remove File
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Processing Mode -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">Processing Mode</label>
                                <div class="space-y-3">
                                    <label class="flex items-center">
                                        <input type="radio" name="processing_mode" value="sync" class="form-radio text-blue-600" checked>
                                        <span class="ml-3">
                                            <span class="text-sm font-medium text-gray-700">Immediate Processing</span>
                                            <span class="block text-xs text-gray-500">For files with less than 1000 records. You'll see results immediately.</span>
                                        </span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="processing_mode" value="async" class="form-radio text-blue-600">
                                        <span class="ml-3">
                                            <span class="text-sm font-medium text-gray-700">Background Processing</span>
                                            <span class="block text-xs text-gray-500">For large files. Processing happens in the background and you'll be notified when complete.</span>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <!-- Import Options -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">Import Options</label>
                                <div class="space-y-3">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="import_options[check_duplicates]" value="1" class="form-checkbox text-blue-600" checked>
                                        <span class="ml-3 text-sm text-gray-700">Check for duplicate inhabitants (based on name and birth date)</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="import_options[update_existing]" value="1" class="form-checkbox text-blue-600">
                                        <span class="ml-3 text-sm text-gray-700">Update existing records if duplicates are found</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="import_options[skip_invalid]" value="1" class="form-checkbox text-blue-600" checked>
                                        <span class="ml-3 text-sm text-gray-700">Skip invalid rows and continue processing</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex space-x-3 pt-4">
                                <button type="button" id="validateBtn" class="flex-1 bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition duration-200 disabled:opacity-50">
                                    <i class="fas fa-check-circle mr-2"></i>Validate File
                                </button>
                                <button type="submit" id="importBtn" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200 disabled:opacity-50" disabled>
                                    <i class="fas fa-upload mr-2"></i>Start Import
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Download Template -->
                    <div class="bg-white shadow-xl rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">Download Template</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <p class="text-sm text-gray-600">Download a template file with the correct format and sample data.</p>
                            <div class="space-y-2">
                                <a href="{{ route('imports.download-template', ['format' => 'xlsx']) }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 inline-flex items-center justify-center">
                                    <i class="fas fa-file-excel mr-2"></i>Excel Template (.xlsx)
                                </a>
                                <a href="{{ route('imports.download-template', ['format' => 'csv']) }}" class="w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200 inline-flex items-center justify-center">
                                    <i class="fas fa-file-csv mr-2"></i>CSV Template (.csv)
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="bg-white shadow-xl rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">Current Statistics</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Total Inhabitants:</span>
                                    <span class="text-sm font-medium text-gray-900">{{ number_format(\App\Models\Inhabitant::where('barangay_id', auth()->user()->barangay_id)->count()) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Active Residents:</span>
                                    <span class="text-sm font-medium text-gray-900">{{ number_format(\App\Models\Inhabitant::where('barangay_id', auth()->user()->barangay_id)->where('status', 'active')->count()) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Your Barangay:</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $barangay->name ?? 'Not Assigned' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Validation Results -->
            <div id="validationResults" class="hidden mt-6">
                <div class="bg-white shadow-xl rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">File Validation Results</h3>
                    </div>
                    <div class="p-6" id="validationContent">
                        <!-- Validation results will be inserted here -->
                    </div>
                </div>
            </div>

            <!-- Import Progress -->
            <div id="importProgress" class="hidden mt-6">
                <div class="bg-white shadow-xl rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Import Progress</h3>
                    </div>
                    <div class="p-6">
                        <div class="mb-4">
                            <div class="flex justify-between text-sm text-gray-600 mb-2">
                                <span>Processing...</span>
                                <span id="progressPercent">0%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div id="progressBar" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                            </div>
                        </div>
                        <div id="progressMessage" class="text-sm text-gray-600">
                            Preparing to process file...
                        </div>
                    </div>
                </div>
            </div>

            <!-- Import Results -->
            @if (session('import_results'))
                @php $results = session('import_results') @endphp
                <div class="mt-6">
                    <div class="bg-white shadow-xl rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900">Import Results</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-green-600">{{ $results['summary']['success_count'] }}</div>
                                    <div class="text-sm text-gray-600">Successful</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-red-600">{{ $results['summary']['error_count'] }}</div>
                                    <div class="text-sm text-gray-600">Errors</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-yellow-600">{{ $results['summary']['skipped_count'] }}</div>
                                    <div class="text-sm text-gray-600">Skipped</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-blue-600">{{ $results['summary']['total_processed'] }}</div>
                                    <div class="text-sm text-gray-600">Total</div>
                                </div>
                            </div>

                            @if (!empty($results['errors']))
                                <div class="mt-6">
                                    <h4 class="text-md font-medium text-gray-900 mb-3">Errors Encountered</h4>
                                    <div class="max-h-64 overflow-y-auto border border-gray-200 rounded">
                                        <table class="min-w-full divide-y divide-gray-200">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Line</th>
                                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Details</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                @foreach (array_slice($results['errors'], 0, 50) as $error)
                                                    <tr>
                                                        <td class="px-3 py-2 text-sm text-gray-900">{{ $error['line'] }}</td>
                                                        <td class="px-3 py-2 text-sm text-gray-900">{{ $error['type'] }}</td>
                                                        <td class="px-3 py-2 text-sm text-gray-900">
                                                            @if (is_array($error['details']))
                                                                {{ json_encode($error['details']) }}
                                                            @else
                                                                {{ $error['details'] }}
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @if (count($results['errors']) > 50)
                                        <p class="mt-2 text-sm text-gray-600">Showing first 50 errors. Total: {{ count($results['errors']) }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('import_file');
            const fileUploadArea = document.getElementById('file-upload-area');
            const fileSelected = document.getElementById('file-selected');
            const fileName = document.getElementById('file-name');
            const fileSize = document.getElementById('file-size');
            const validateBtn = document.getElementById('validateBtn');
            const importBtn = document.getElementById('importBtn');
            const importForm = document.getElementById('importForm');
            
            // File selection handling
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    showFileSelected(file);
                }
            });

            // Drag and drop handling
            const dropArea = fileUploadArea.parentElement;
            
            dropArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                dropArea.classList.add('border-blue-400', 'bg-blue-50');
            });

            dropArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                dropArea.classList.remove('border-blue-400', 'bg-blue-50');
            });

            dropArea.addEventListener('drop', function(e) {
                e.preventDefault();
                dropArea.classList.remove('border-blue-400', 'bg-blue-50');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    showFileSelected(files[0]);
                }
            });

            // Validate button click
            validateBtn.addEventListener('click', function() {
                if (!fileInput.files[0]) {
                    alert('Please select a file first.');
                    return;
                }
                
                validateFile();
            });

            // Form submission
            importForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                if (!fileInput.files[0]) {
                    alert('Please select a file first.');
                    return;
                }
                
                startImport();
            });

            function showFileSelected(file) {
                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);
                fileUploadArea.classList.add('hidden');
                fileSelected.classList.remove('hidden');
                validateBtn.disabled = false;
            }

            function clearFile() {
                fileInput.value = '';
                fileUploadArea.classList.remove('hidden');
                fileSelected.classList.add('hidden');
                validateBtn.disabled = true;
                importBtn.disabled = true;
                hideValidationResults();
            }

            function validateFile() {
                const formData = new FormData();
                formData.append('import_file', fileInput.files[0]);
                formData.append('_token', document.querySelector('input[name="_token"]').value);
                
                validateBtn.disabled = true;
                validateBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Validating...';
                
                fetch('{{ route("imports.validate") }}', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    showValidationResults(data);
                    importBtn.disabled = !data.valid;
                })
                .catch(error => {
                    console.error('Validation error:', error);
                    alert('Validation failed. Please try again.');
                })
                .finally(() => {
                    validateBtn.disabled = false;
                    validateBtn.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Validate File';
                });
            }

            function showValidationResults(results) {
                const resultsDiv = document.getElementById('validationResults');
                const contentDiv = document.getElementById('validationContent');
                
                let html = `
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div class="text-center">
                            <div class="text-lg font-bold ${results.valid ? 'text-green-600' : 'text-red-600'}">
                                ${results.valid ? 'VALID' : 'INVALID'}
                            </div>
                            <div class="text-sm text-gray-600">File Status</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold text-blue-600">${results.estimated_rows || 0}</div>
                            <div class="text-sm text-gray-600">Estimated Rows</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold text-gray-600">${formatFileSize(results.file_size)}</div>
                            <div class="text-sm text-gray-600">File Size</div>
                        </div>
                    </div>
                `;

                if (results.errors && results.errors.length > 0) {
                    html += `
                        <div class="mt-4">
                            <h4 class="font-medium text-red-600 mb-2">Errors:</h4>
                            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                                ${results.errors.map(error => `<li>${error}</li>`).join('')}
                            </ul>
                        </div>
                    `;
                }

                if (results.warnings && results.warnings.length > 0) {
                    html += `
                        <div class="mt-4">
                            <h4 class="font-medium text-yellow-600 mb-2">Warnings:</h4>
                            <ul class="list-disc list-inside text-sm text-yellow-600 space-y-1">
                                ${results.warnings.map(warning => `<li>${warning}</li>`).join('')}
                            </ul>
                        </div>
                    `;
                }

                contentDiv.innerHTML = html;
                resultsDiv.classList.remove('hidden');
            }

            function hideValidationResults() {
                document.getElementById('validationResults').classList.add('hidden');
            }

            function startImport() {
                const formData = new FormData(importForm);
                const processingMode = formData.get('processing_mode');
                
                showImportProgress();
                
                fetch('{{ route("imports.upload") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (processingMode === 'async') {
                            showAsyncProcessingMessage();
                        } else {
                            showImportResults(data.results);
                        }
                    } else {
                        throw new Error(data.message || 'Import failed');
                    }
                })
                .catch(error => {
                    console.error('Import error:', error);
                    alert('Import failed: ' + error.message);
                    hideImportProgress();
                });
            }

            function showImportProgress() {
                document.getElementById('importProgress').classList.remove('hidden');
                document.getElementById('progressBar').style.width = '10%';
                document.getElementById('progressPercent').textContent = '10%';
                document.getElementById('progressMessage').textContent = 'Processing file...';
            }

            function hideImportProgress() {
                document.getElementById('importProgress').classList.add('hidden');
            }

            function showAsyncProcessingMessage() {
                hideImportProgress();
                alert('Import started successfully! Processing in the background. You will be notified when complete.');
                window.location.reload();
            }

            function showImportResults(results) {
                hideImportProgress();
                // Reload page to show results
                window.location.reload();
            }

            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Make clearFile function global
            window.clearFile = clearFile;
        });
    </script>
    @endpush
</x-app-layout>
