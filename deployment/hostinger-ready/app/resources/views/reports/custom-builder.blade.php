<x-app-with-sidebar>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Custom Report Builder</h1>
                <p class="text-sm text-gray-600 mt-1">Create custom reports with drag-and-drop field selection and advanced filters</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6" x-data="customReportBuilder()" x-init="init()">
        <!-- Report Actions -->
        <div class="flex items-center justify-between bg-gray-50 rounded-lg p-4 border border-gray-200">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span class="text-sm font-medium text-gray-700">Report Builder</span>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('reports.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500 transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Reports
                </a>
                <button @click="saveTemplate()"
                        :disabled="selectedFields.length === 0"
                        class="inline-flex items-center px-4 py-2 bg-gov-primary-600 text-white text-sm font-medium rounded-md hover:bg-gov-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Save Template
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Available Fields Panel -->
            <div class="lg:col-span-1">
                <div class="gov-card h-fit">
                    <div class="gov-card-header">
                        <h3 class="text-lg font-medium text-gray-900">Available Fields</h3>
                        <p class="text-sm text-gray-600">Drag fields to the report area or click to add</p>
                    </div>
                    <div class="gov-card-body">
                        <!-- Search Fields -->
                        <div class="mb-4">
                            <input type="text" 
                                   x-model="fieldSearch"
                                   placeholder="Search fields..."
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gov-primary-500 focus:border-gov-primary-500">
                        </div>

                        <!-- Field Categories -->
                        <div class="space-y-4">
                            <template x-for="(category, categoryName) in groupedFields" :key="categoryName">
                                <div>
                                    <button @click="toggleCategory(categoryName)"
                                            class="flex items-center justify-between w-full text-left text-sm font-medium text-gray-700 hover:text-gray-900">
                                        <span x-text="categoryName"></span>
                                        <svg class="w-4 h-4 transition-transform duration-200"
                                             :class="{ 'rotate-180': expandedCategories.includes(categoryName) }"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <div x-show="expandedCategories.includes(categoryName)"
                                         x-transition
                                         class="mt-2 space-y-1">
                                        <template x-for="field in category" :key="field.key">
                                            <div class="field-item"
                                                 draggable="true"
                                                 @dragstart="dragStart($event, field)"
                                                 @click="addField(field)"
                                                 :class="{ 'field-selected': selectedFields.includes(field.key) }">
                                                <span x-text="field.label" class="text-sm"></span>
                                                <svg x-show="selectedFields.includes(field.key)" 
                                                     class="w-4 h-4 text-green-500" 
                                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Saved Templates -->
                <div class="gov-card mt-6" x-show="Object.keys(savedTemplates).length > 0">
                    <div class="gov-card-header">
                        <h3 class="text-lg font-medium text-gray-900">Saved Templates</h3>
                        <p class="text-sm text-gray-600">Load previously saved report configurations</p>
                    </div>
                    <div class="gov-card-body">
                        <div class="space-y-2">
                            <template x-for="(template, templateName) in savedTemplates" :key="templateName">
                                <div class="flex items-center justify-between p-2 bg-gray-50 rounded border">
                                    <button @click="loadTemplate(templateName)"
                                            class="text-sm text-gov-primary-600 hover:text-gov-primary-800 font-medium">
                                        <span x-text="templateName"></span>
                                    </button>
                                    <button @click="deleteTemplate(templateName)"
                                            class="text-red-500 hover:text-red-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Report Builder Area -->
            <div class="lg:col-span-2">
                <!-- Selected Fields -->
                <div class="gov-card mb-6">
                    <div class="gov-card-header">
                        <h3 class="text-lg font-medium text-gray-900">Selected Fields</h3>
                        <p class="text-sm text-gray-600">Drag to reorder, click to remove</p>
                    </div>
                    <div class="gov-card-body">
                        <div class="min-h-24 border-2 border-dashed border-gray-300 rounded-lg p-4"
                             @drop="drop($event)"
                             @dragover="allowDrop($event)"
                             :class="{ 'border-gov-primary-500 bg-gov-primary-50': isDragOver }">
                            
                            <template x-if="selectedFields.length === 0">
                                <div class="text-center text-gray-500">
                                    <svg class="w-12 h-12 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <p>Drag fields here or click fields from the left panel</p>
                                </div>
                            </template>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2" x-sortable="updateFieldOrder">
                                <template x-for="(fieldKey, index) in selectedFields" :key="fieldKey">
                                    <div class="selected-field-item" 
                                         data-field-key="x-bind:fieldKey">
                                        <span x-text="getFieldLabel(fieldKey)" class="flex-1"></span>
                                        <button @click="removeField(fieldKey)" class="text-red-500 hover:text-red-700">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="gov-card mb-6">
                    <div class="gov-card-header">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900">Filters</h3>
                                <p class="text-sm text-gray-600">Add conditions to filter your data</p>
                            </div>
                            <button @click="addFilter()"
                                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gov-primary-700 bg-gov-primary-100 hover:bg-gov-primary-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Add Filter
                            </button>
                        </div>
                    </div>
                    <div class="gov-card-body">
                        <template x-if="filters.length === 0">
                            <div class="text-center text-gray-500 py-4">
                                <p>No filters applied. Click "Add Filter" to add conditions.</p>
                            </div>
                        </template>

                        <div class="space-y-4">
                            <template x-for="(filter, index) in filters" :key="index">
                                <div class="filter-row">
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                                        <!-- Field Selection -->
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Field</label>
                                            <select x-model="filter.field" 
                                                    @change="updateFilterOperators(index)"
                                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gov-primary-500 focus:border-gov-primary-500">
                                                <option value="">Select field...</option>
                                                <template x-for="field in availableFields" :key="field.key">
                                                    <option :value="field.key" x-text="field.label"></option>
                                                </template>
                                            </select>
                                        </div>

                                        <!-- Operator Selection -->
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Condition</label>
                                            <select x-model="filter.operator" 
                                                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gov-primary-500 focus:border-gov-primary-500">
                                                <option value="">Select condition...</option>
                                                <template x-for="(label, op) in filter.availableOperators" :key="op">
                                                    <option :value="op" x-text="label"></option>
                                                </template>
                                            </select>
                                        </div>

                                        <!-- Value Input -->
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Value</label>
                                            
                                            <!-- Between operator - dual inputs -->
                                            <template x-if="filter.operator === 'between'">
                                                <div class="grid grid-cols-2 gap-2">
                                                    <input :type="getInputType(filter.field)" 
                                                           x-model="filter.value_from"
                                                           placeholder="From..."
                                                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gov-primary-500 focus:border-gov-primary-500">
                                                    <input :type="getInputType(filter.field)" 
                                                           x-model="filter.value_to"
                                                           placeholder="To..."
                                                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gov-primary-500 focus:border-gov-primary-500">
                                                </div>
                                            </template>
                                            
                                            <!-- Boolean operator - select dropdown -->
                                            <template x-if="getFieldType(filter.field) === 'boolean' && filter.operator !== 'between'">
                                                <select x-model="filter.value"
                                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gov-primary-500 focus:border-gov-primary-500">
                                                    <option value="">Select value...</option>
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </select>
                                            </template>
                                            
                                            <!-- Select fields with predefined options -->
                                            <template x-if="getFieldType(filter.field) === 'select' && filter.operator !== 'between'">
                                                <select x-model="filter.value"
                                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gov-primary-500 focus:border-gov-primary-500">
                                                    <option value="">Select value...</option>
                                                    <template x-for="option in getSelectOptions(filter.field)" :key="option.value">
                                                        <option :value="option.value" x-text="option.label"></option>
                                                    </template>
                                                </select>
                                            </template>
                                            
                                            <!-- Null/Not Null operators - no input needed -->
                                            <template x-if="['is_null', 'is_not_null'].includes(filter.operator)">
                                                <div class="flex items-center px-3 py-2 text-sm text-gray-500 bg-gray-50 border border-gray-300 rounded-md">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    No value required
                                                </div>
                                            </template>
                                            
                                            <!-- Regular input for other operators -->
                                            <template x-if="filter.operator && !['between', 'is_null', 'is_not_null'].includes(filter.operator) && getFieldType(filter.field) !== 'boolean' && getFieldType(filter.field) !== 'select'">
                                                <input :type="getInputType(filter.field)" 
                                                       x-model="filter.value"
                                                       :placeholder="getInputPlaceholder(filter.field, filter.operator)"
                                                       class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gov-primary-500 focus:border-gov-primary-500">
                                            </template>
                                        </div>

                                        <!-- Remove Button -->
                                        <div class="flex items-end">
                                            <button @click="removeFilter(index)"
                                                    class="w-full px-3 py-2 bg-red-100 text-red-700 text-sm font-medium rounded-md hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Sort & Export Options -->
                <div class="gov-card mb-6">
                    <div class="gov-card-header">
                        <h3 class="text-lg font-medium text-gray-900">Sort & Export Options</h3>
                        <p class="text-sm text-gray-600">Configure output settings</p>
                    </div>
                    <div class="gov-card-body">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Sort By -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
                                <select x-model="sortBy" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gov-primary-500 focus:border-gov-primary-500">
                                    <option value="">Default</option>
                                    <template x-for="field in availableFields" :key="field.key">
                                        <option :value="field.key" x-text="field.label"></option>
                                    </template>
                                </select>
                            </div>

                            <!-- Sort Direction -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Direction</label>
                                <select x-model="sortDirection" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gov-primary-500 focus:border-gov-primary-500">
                                    <option value="asc">Ascending</option>
                                    <option value="desc">Descending</option>
                                </select>
                            </div>

                            <!-- Export Format -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Export Format</label>
                                <select x-model="exportFormat" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gov-primary-500 focus:border-gov-primary-500">
                                    <option value="html">View Online</option>
                                    <option value="pdf">PDF Document</option>
                                    <option value="excel">Excel Spreadsheet</option>
                                    <option value="csv">CSV File</option>
                                    <option value="kml">KML (Geographic Data)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Preview & Generate -->
                <div class="flex justify-end space-x-3">
                    <button @click="previewReport()"
                            :disabled="selectedFields.length === 0"
                            class="inline-flex items-center px-6 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500 disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        Preview
                    </button>
                    <button @click="generateReport()"
                            :disabled="selectedFields.length === 0"
                            class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-gov-primary-600 hover:bg-gov-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500 disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Generate Report
                    </button>
                </div>
            </div>
        </div>

        <!-- Preview Modal -->
        <div x-show="showPreview" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto"
             @click="showPreview = false">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
                
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full"
                     @click.stop>
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="flex items-start">
                            <div class="w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                                    Report Preview (First 10 rows)
                                </h3>
                                
                                <div x-show="previewData.length > 0" class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <template x-for="field in selectedFields" :key="field">
                                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" 
                                                        x-text="getFieldLabel(field)"></th>
                                                </template>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <template x-for="row in previewData" :key="row.id">
                                                <tr>
                                                    <template x-for="field in selectedFields" :key="field">
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" 
                                                            x-text="row[field] || ''"></td>
                                                    </template>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div x-show="previewData.length === 0" class="text-center py-8 text-gray-500">
                                    No data found with current filters.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button @click="showPreview = false"
                                class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        function customReportBuilder() {
            return {
                // Data
                availableFields: @json(collect($availableFields)->map(function($label, $key) {
                    return ['key' => $key, 'label' => $label];
                })->values()),
                selectedFields: [],
                filters: [],
                sortBy: '',
                sortDirection: 'asc',
                exportFormat: 'html',
                
                // UI State
                fieldSearch: '',
                expandedCategories: ['Basic Information'],
                isDragOver: false,
                showPreview: false,
                previewData: [],
                
                // Templates
                savedTemplates: @json($savedTemplates),
                
                // Initialize
                init() {
                    this.initSortable();
                },

                // Computed
                get groupedFields() {
                    const groups = {
                        'Basic Information': [],
                        'Contact Information': [],
                        'Education & Employment': [],
                        'Health & Social': [],
                        'Civic Information': [],
                        'Household Information': [],
                        'System Information': []
                    };

                    this.availableFields.forEach(field => {
                        const searchMatch = !this.fieldSearch || 
                            field.label.toLowerCase().includes(this.fieldSearch.toLowerCase());
                        
                        if (!searchMatch) return;

                        // Categorize fields
                        if (['first_name', 'middle_name', 'last_name', 'suffix', 'birth_date', 'age', 'gender', 'civil_status', 'nationality', 'religion', 'ethnicity'].includes(field.key)) {
                            groups['Basic Information'].push(field);
                        } else if (['mobile_number', 'email', 'address_line_1', 'address_line_2', 'zone', 'barangay_name'].includes(field.key)) {
                            groups['Contact Information'].push(field);
                        } else if (['education_level', 'occupation', 'monthly_income', 'employment_status'].includes(field.key)) {
                            groups['Education & Employment'].push(field);
                        } else if (['is_pwd', 'pwd_type', 'is_senior', 'is_4ps', 'is_ip', 'is_solo_parent'].includes(field.key)) {
                            groups['Health & Social'].push(field);
                        } else if (['registered_voter', 'resident_voter', 'last_voted_year', 'voter_id_number'].includes(field.key)) {
                            groups['Civic Information'].push(field);
                        } else if (['household_type', 'household_income', 'household_members'].includes(field.key)) {
                            groups['Household Information'].push(field);
                        } else {
                            groups['System Information'].push(field);
                        }
                    });

                    // Filter out empty groups
                    return Object.fromEntries(
                        Object.entries(groups).filter(([key, value]) => value.length > 0)
                    );
                },

                // Methods
                toggleCategory(categoryName) {
                    const index = this.expandedCategories.indexOf(categoryName);
                    if (index > -1) {
                        this.expandedCategories.splice(index, 1);
                    } else {
                        this.expandedCategories.push(categoryName);
                    }
                },

                dragStart(event, field) {
                    event.dataTransfer.setData('text/plain', field.key);
                },

                allowDrop(event) {
                    event.preventDefault();
                    this.isDragOver = true;
                },

                drop(event) {
                    event.preventDefault();
                    this.isDragOver = false;
                    const fieldKey = event.dataTransfer.getData('text/plain');
                    this.addFieldByKey(fieldKey);
                },

                addField(field) {
                    this.addFieldByKey(field.key);
                },

                addFieldByKey(fieldKey) {
                    if (!this.selectedFields.includes(fieldKey)) {
                        this.selectedFields.push(fieldKey);
                    }
                },

                removeField(fieldKey) {
                    const index = this.selectedFields.indexOf(fieldKey);
                    if (index > -1) {
                        this.selectedFields.splice(index, 1);
                    }
                },

                getFieldLabel(fieldKey) {
                    const field = this.availableFields.find(f => f.key === fieldKey);
                    return field ? field.label : fieldKey;
                },

                updateFieldOrder(newOrder) {
                    this.selectedFields = newOrder;
                },

                initSortable() {
                    this.$nextTick(() => {
                        const container = document.querySelector('[x-sortable]');
                        if (container) {
                            new Sortable(container, {
                                animation: 150,
                                onEnd: (evt) => {
                                    const newOrder = Array.from(evt.to.children).map(el => 
                                        el.getAttribute('data-field-key')
                                    );
                                    this.selectedFields = newOrder;
                                }
                            });
                        }
                    });
                },

                addFilter() {
                    this.filters.push({
                        field: '',
                        operator: '',
                        value: '',
                        value_from: '',
                        value_to: '',
                        availableOperators: {}
                    });
                },

                removeFilter(index) {
                    this.filters.splice(index, 1);
                },

                getFieldType(fieldKey) {
                    // Define field types for different fields
                    const fieldTypes = {
                        // Numeric fields
                        'age': 'number',
                        'monthly_income': 'number',
                        'household_income': 'number',
                        'household_members': 'number',
                        'last_voted_year': 'number',
                        
                        // Date fields
                        'birth_date': 'date',
                        'created_at': 'date',
                        'updated_at': 'date',
                        
                        // Boolean fields
                        'is_pwd': 'boolean',
                        'is_senior': 'boolean',
                        'is_4ps': 'boolean',
                        'is_ip': 'boolean',
                        'is_solo_parent': 'boolean',
                        'registered_voter': 'boolean',
                        'resident_voter': 'boolean',
                        
                        // Select/Enum fields
                        'gender': 'select',
                        'civil_status': 'select',
                        'education_level': 'select',
                        'employment_status': 'select',
                        'household_type': 'select',
                        'status': 'select'
                    };
                    
                    return fieldTypes[fieldKey] || 'string';
                },

                getInputType(fieldKey) {
                    const fieldType = this.getFieldType(fieldKey);
                    switch (fieldType) {
                        case 'number':
                            return 'number';
                        case 'date':
                            return 'date';
                        default:
                            return 'text';
                    }
                },

                getInputPlaceholder(fieldKey, operator) {
                    const fieldType = this.getFieldType(fieldKey);
                    
                    switch (operator) {
                        case 'greater_than':
                            return fieldType === 'number' ? 'Enter minimum value...' : 
                                   fieldType === 'date' ? 'Select start date...' : 'Enter value...';
                        case 'less_than':
                            return fieldType === 'number' ? 'Enter maximum value...' : 
                                   fieldType === 'date' ? 'Select end date...' : 'Enter value...';
                        case 'equals':
                            return fieldType === 'number' ? 'Enter exact value...' : 
                                   fieldType === 'date' ? 'Select specific date...' : 'Enter exact text...';
                        case 'contains':
                            return 'Enter text to search for...';
                        case 'starts_with':
                            return 'Enter starting text...';
                        case 'ends_with':
                            return 'Enter ending text...';
                        default:
                            return 'Enter value...';
                    }
                },

                getSelectOptions(fieldKey) {
                    const selectOptions = {
                        'gender': [
                            { value: 'Male', label: 'Male' },
                            { value: 'Female', label: 'Female' }
                        ],
                        'civil_status': [
                            { value: 'Single', label: 'Single' },
                            { value: 'Married', label: 'Married' },
                            { value: 'Divorced', label: 'Divorced' },
                            { value: 'Widowed', label: 'Widowed' },
                            { value: 'Separated', label: 'Separated' }
                        ],
                        'education_level': [
                            { value: 'No Formal Education', label: 'No Formal Education' },
                            { value: 'Elementary', label: 'Elementary' },
                            { value: 'High School', label: 'High School' },
                            { value: 'Vocational', label: 'Vocational' },
                            { value: 'College', label: 'College' },
                            { value: 'Graduate Studies', label: 'Graduate Studies' }
                        ],
                        'employment_status': [
                            { value: 'Employed', label: 'Employed' },
                            { value: 'Unemployed', label: 'Unemployed' },
                            { value: 'Self-employed', label: 'Self-employed' },
                            { value: 'Retired', label: 'Retired' },
                            { value: 'Student', label: 'Student' }
                        ],
                        'household_type': [
                            { value: 'Single Family', label: 'Single Family' },
                            { value: 'Extended Family', label: 'Extended Family' },
                            { value: 'Nuclear Family', label: 'Nuclear Family' },
                            { value: 'Blended Family', label: 'Blended Family' }
                        ],
                        'status': [
                            { value: 'active', label: 'Active' },
                            { value: 'inactive', label: 'Inactive' },
                            { value: 'moved', label: 'Moved' },
                            { value: 'deceased', label: 'Deceased' }
                        ]
                    };
                    
                    return selectOptions[fieldKey] || [];
                },

                async updateFilterOperators(index) {
                    const filter = this.filters[index];
                    if (!filter.field) return;

                    try {
                        const fieldType = this.getFieldType(filter.field);
                        const response = await fetch(`/reports/custom/operators?field_type=${fieldType}`);
                        const operators = await response.json();
                        filter.availableOperators = operators;
                        
                        // Reset operator if current one is not available for new field type
                        if (filter.operator && !operators[filter.operator]) {
                            filter.operator = '';
                        }
                    } catch (error) {
                        console.error('Error fetching operators:', error);
                    }
                },

                async previewReport() {
                    if (this.selectedFields.length === 0) return;

                    try {
                        const response = await fetch('/reports/custom/preview', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                fields: this.selectedFields,
                                filters: this.filters.filter(f => f.field && f.operator)
                            })
                        });

                        const data = await response.json();
                        if (data.success) {
                            this.previewData = data.results;
                            this.showPreview = true;
                        }
                    } catch (error) {
                        console.error('Error previewing report:', error);
                        alert('Error generating preview. Please try again.');
                    }
                },

                generateReport() {
                    if (this.selectedFields.length === 0) return;

                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '/reports/custom/generate';

                    // Add CSRF token
                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    form.appendChild(csrfToken);

                    // Add fields
                    this.selectedFields.forEach(field => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'fields[]';
                        input.value = field;
                        form.appendChild(input);
                    });

                    // Add filters
                    this.filters.forEach((filter, index) => {
                        if (filter.field && filter.operator) {
                            ['field', 'operator', 'value', 'value_from', 'value_to'].forEach(prop => {
                                const input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = `filters[${index}][${prop}]`;
                                input.value = filter[prop] || '';
                                form.appendChild(input);
                            });
                        }
                    });

                    // Add sort options
                    ['sortBy', 'sortDirection', 'exportFormat'].forEach(prop => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = prop.replace(/([A-Z])/g, '_$1').toLowerCase();
                        input.value = this[prop];
                        form.appendChild(input);
                    });

                    document.body.appendChild(form);
                    form.submit();
                    document.body.removeChild(form);
                },

                async saveTemplate() {
                    const templateName = prompt('Enter a name for this template:');
                    if (!templateName) return;

                    try {
                        const response = await fetch('/reports/custom/generate', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                fields: this.selectedFields,
                                filters: this.filters,
                                sort_by: this.sortBy,
                                sort_direction: this.sortDirection,
                                save_template: true,
                                template_name: templateName
                            })
                        });

                        if (response.ok) {
                            this.savedTemplates[templateName] = {
                                name: templateName,
                                fields: this.selectedFields,
                                filters: this.filters
                            };
                            alert('Template saved successfully!');
                        }
                    } catch (error) {
                        console.error('Error saving template:', error);
                        alert('Error saving template. Please try again.');
                    }
                },

                async loadTemplate(templateName) {
                    try {
                        const response = await fetch(`/reports/custom/template/${encodeURIComponent(templateName)}`);
                        const template = await response.json();

                        this.selectedFields = template.fields || [];
                        this.filters = template.filters || [];
                        this.sortBy = template.sort_by || '';
                        this.sortDirection = template.sort_direction || 'asc';

                        alert('Template loaded successfully!');
                    } catch (error) {
                        console.error('Error loading template:', error);
                        alert('Error loading template. Please try again.');
                    }
                },

                async deleteTemplate(templateName) {
                    if (!confirm(`Are you sure you want to delete the template "${templateName}"?`)) return;

                    try {
                        const response = await fetch(`/reports/custom/template/${encodeURIComponent(templateName)}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        });

                        if (response.ok) {
                            delete this.savedTemplates[templateName];
                            alert('Template deleted successfully!');
                        }
                    } catch (error) {
                        console.error('Error deleting template:', error);
                        alert('Error deleting template. Please try again.');
                    }
                }
            }
        }
    </script>
    @endpush

    @push('styles')
    <style>
        .field-item {
            @apply flex items-center justify-between p-2 text-sm border border-gray-200 rounded cursor-pointer hover:bg-gray-50 transition-colors duration-200;
        }

        .field-item:hover {
            @apply border-gov-primary-300 bg-gov-primary-50;
        }

        .field-selected {
            @apply bg-gov-primary-100 border-gov-primary-300;
        }

        .selected-field-item {
            @apply flex items-center justify-between p-3 bg-white border border-gray-200 rounded-lg shadow-sm cursor-move;
        }

        .selected-field-item:hover {
            @apply shadow-md border-gov-primary-300;
        }

        .filter-row {
            @apply p-4 bg-gray-50 border border-gray-200 rounded-lg;
        }

        .sortable-ghost {
            @apply opacity-50;
        }
    </style>
    @endpush
</x-app-with-sidebar>
