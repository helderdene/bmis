{{-- BMIS Style Guide Component --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    BMIS Style Guide
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    Enhanced styling components for Barangay Management Information System
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('dashboard') }}" class="bmis-btn-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        {{-- Sidebar and Navigation Section --}}
        <div class="bmis-card">
            <div class="bmis-card-header">
                <h2 class="bmis-card-title">Sidebar Navigation</h2>
                <p class="bmis-card-subtitle">Philippine government-branded navigation with Manila City colors</p>
            </div>
            <div class="bmis-card-body">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-4">Sidebar Features</h4>
                        <ul class="space-y-3 text-sm text-gray-600">
                            <li class="flex items-center gap-2">
                                <div class="w-2 h-2 bg-success-500 rounded-full"></div>
                                <span><strong>Manila City Branding:</strong> Official colors and logo</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <div class="w-2 h-2 bg-success-500 rounded-full"></div>
                                <span><strong>User Profile:</strong> Avatar, name, barangay, and role</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <div class="w-2 h-2 bg-success-500 rounded-full"></div>
                                <span><strong>Module Organization:</strong> Collapsible sections for different BMIS modules</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <div class="w-2 h-2 bg-success-500 rounded-full"></div>
                                <span><strong>Permission-Based:</strong> Menu items based on user roles and permissions</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <div class="w-2 h-2 bg-success-500 rounded-full"></div>
                                <span><strong>Mobile Responsive:</strong> Collapsible mobile version with overlay</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <div class="w-2 h-2 bg-success-500 rounded-full"></div>
                                <span><strong>Philippine Flag Accents:</strong> Subtle use of flag colors in indicators</span>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-4">Navigation Modules</h4>
                        <div class="space-y-2 text-sm">
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <strong class="text-gov-primary-700">🏠 Dashboard</strong>
                                <p class="text-gray-600 mt-1">Main overview and statistics</p>
                            </div>
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <strong class="text-gov-primary-700">👥 Inhabitants</strong>
                                <p class="text-gray-600 mt-1">Resident registration, search, ID cards, export/import</p>
                            </div>
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <strong class="text-gov-primary-700">🏘️ Households</strong>
                                <p class="text-gray-600 mt-1">Household management and family structures</p>
                            </div>
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <strong class="text-gov-primary-700">💼 Programs & Benefits</strong>
                                <p class="text-gray-600 mt-1">Government programs, beneficiaries, distributions</p>
                            </div>
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <strong class="text-gov-primary-700">📊 Reports</strong>
                                <p class="text-gray-600 mt-1">Data analytics and government reporting</p>
                            </div>
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <strong class="text-gov-primary-700">⚙️ Administration</strong>
                                <p class="text-gray-600 mt-1">User management and system settings</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Typography Section --}}
        <div class="bmis-card mb-8">
            <div class="bmis-card-header">
                <h2 class="bmis-card-title">Typography</h2>
            </div>
            <div class="bmis-card-body space-y-4">
                <div>
                    <h1 class="text-4xl font-bold bmis-text-gradient mb-2">Heading 1 - Large Title</h1>
                    <h2 class="text-3xl font-bold text-gov-primary-700 mb-2">Heading 2 - Section Title</h2>
                    <h3 class="text-2xl font-semibold text-gov-primary-700 mb-2">Heading 3 - Subsection</h3>
                    <h4 class="text-xl font-semibold text-gov-primary-700 mb-2">Heading 4 - Component Title</h4>
                    <p class="text-gray-700 leading-relaxed">Regular paragraph text with proper leading and spacing for optimal readability in government documents and forms.</p>
                    <p class="text-sm text-gray-600 mt-2">Small text for helper information and additional details.</p>
                </div>
            </div>
        </div>

        {{-- Buttons Section --}}
        <div class="bmis-card mb-8">
            <div class="bmis-card-header">
                <h2 class="bmis-card-title">Button Components</h2>
            </div>
            <div class="bmis-card-body">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="space-y-3">
                        <h4 class="font-semibold text-gray-700">Primary Buttons</h4>
                        <button class="bmis-btn-primary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Primary Action
                        </button>
                        <button class="bmis-btn-primary bmis-btn-sm">Small Primary</button>
                        <button class="bmis-btn-primary bmis-btn-lg">Large Primary</button>
                    </div>

                    <div class="space-y-3">
                        <h4 class="font-semibold text-gray-700">Secondary Actions</h4>
                        <button class="bmis-btn-secondary">Secondary Action</button>
                        <button class="bmis-btn-outline">Outline Button</button>
                        <button class="bmis-btn-ghost">Ghost Button</button>
                    </div>

                    <div class="space-y-3">
                        <h4 class="font-semibold text-gray-700">Status Buttons</h4>
                        <button class="bmis-btn-success">Success Action</button>
                        <button class="bmis-btn-warning">Warning Action</button>
                        <button class="bmis-btn-danger">Danger Action</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Components Section --}}
        <div class="bmis-card mb-8">
            <div class="bmis-card-header">
                <h2 class="bmis-card-title">Form Components</h2>
            </div>
            <div class="bmis-card-body">
                <div class="bmis-form-section">
                    <div class="bmis-form-header">
                        <h3 class="bmis-form-title">Sample Form Section</h3>
                        <p class="bmis-form-description">Demonstration of enhanced form styling with proper spacing and visual hierarchy</p>
                    </div>
                    <div class="bmis-form-body">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bmis-input-group">
                                <label class="bmis-label bmis-label-required">Full Name</label>
                                <input type="text" class="bmis-input" placeholder="Enter full name">
                                <div class="bmis-help-text">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Enter your complete legal name
                                </div>
                            </div>

                            <div class="bmis-input-group">
                                <label class="bmis-label">Barangay</label>
                                <select class="bmis-select">
                                    <option>Select Barangay</option>
                                    <option>Barangay 1</option>
                                    <option>Barangay 2</option>
                                </select>
                            </div>

                            <div class="bmis-input-group col-span-full">
                                <label class="bmis-label">Address</label>
                                <textarea class="bmis-textarea" placeholder="Enter complete address"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Status and Badges Section --}}
        <div class="bmis-card mb-8">
            <div class="bmis-card-header">
                <h2 class="bmis-card-title">Status Indicators & Badges</h2>
            </div>
            <div class="bmis-card-body">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-4">Status Indicators</h4>
                        <div class="space-y-3">
                            <div class="bmis-status-active">
                                <div class="bmis-status-dot"></div>
                                Active Status
                            </div>
                            <div class="bmis-status-pending">
                                <div class="bmis-status-dot"></div>
                                Pending Review
                            </div>
                            <div class="bmis-status-inactive">
                                <div class="bmis-status-dot"></div>
                                Inactive
                            </div>
                            <div class="bmis-status-error">
                                <div class="bmis-status-dot"></div>
                                Error State
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="font-semibold text-gray-700 mb-4">Badges</h4>
                        <div class="flex flex-wrap gap-2">
                            <span class="bmis-badge-primary">Primary</span>
                            <span class="bmis-badge-success">Success</span>
                            <span class="bmis-badge-warning">Warning</span>
                            <span class="bmis-badge-danger">Danger</span>
                            <span class="bmis-badge-gray">Neutral</span>
                            <span class="bmis-badge-primary bmis-badge-lg">Large Badge</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Alert Components Section --}}
        <div class="bmis-card mb-8">
            <div class="bmis-card-header">
                <h2 class="bmis-card-title">Alert Components</h2>
            </div>
            <div class="bmis-card-body space-y-4">
                <div class="bmis-alert-success">
                    <div class="bmis-alert-title">Success</div>
                    <div class="bmis-alert-message">Your resident registration has been successfully processed.</div>
                </div>

                <div class="bmis-alert-info">
                    <div class="bmis-alert-title">Information</div>
                    <div class="bmis-alert-message">Please review the household information before submitting.</div>
                </div>

                <div class="bmis-alert-warning">
                    <div class="bmis-alert-title">Warning</div>
                    <div class="bmis-alert-message">Some required documents are missing from this resident's profile.</div>
                </div>

                <div class="bmis-alert-danger">
                    <div class="bmis-alert-title">Error</div>
                    <div class="bmis-alert-message">Unable to process the request. Please check the data and try again.</div>
                </div>
            </div>
        </div>

        {{-- Card Variations Section --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            {{-- Standard Card --}}
            <div class="bmis-card">
                <div class="bmis-card-header">
                    <h3 class="bmis-card-title">Standard Card</h3>
                    <p class="bmis-card-subtitle">Regular elevation with hover effects</p>
                </div>
                <div class="bmis-card-body">
                    <p class="text-gray-600">This is a standard card component with subtle shadows and smooth hover transitions.</p>
                </div>
                <div class="bmis-card-footer">
                    <button class="bmis-btn-primary bmis-btn-sm">Action</button>
                    <span class="bmis-badge-primary">New</span>
                </div>
            </div>

            {{-- Elevated Card --}}
            <div class="bmis-card-elevated">
                <div class="bmis-card-header">
                    <h3 class="bmis-card-title">Elevated Card</h3>
                    <p class="bmis-card-subtitle">Enhanced shadow and prominence</p>
                </div>
                <div class="bmis-card-body">
                    <p class="text-gray-600">This elevated card draws more attention with stronger shadows and visual weight.</p>
                </div>
                <div class="bmis-card-footer">
                    <button class="bmis-btn-outline bmis-btn-sm">Secondary</button>
                    <span class="bmis-badge-success">Featured</span>
                </div>
            </div>

            {{-- Stats Card --}}
            <div class="bmis-stat-card">
                <div class="bmis-stat-header">
                    <div class="bmis-stat-icon" style="--icon-from: #059669; --icon-to: #047857;">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="bmis-stat-trend-up">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                        +12%
                    </div>
                </div>
                <div class="bmis-stat-number">1,650</div>
                <div class="bmis-stat-label">Total Residents</div>
            </div>
        </div>

        {{-- Data Table Section --}}
        <div class="bmis-table">
            <div class="bmis-table-header">
                <div>
                    <h3 class="bmis-table-title">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Sample Data Table
                    </h3>
                    <p class="bmis-table-subtitle">Enhanced table styling with proper spacing and visual hierarchy</p>
                </div>
            </div>
            <table class="bmis-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Barangay</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Cecil Pollich Kuhn</td>
                        <td>Barangay 1</td>
                        <td><span class="bmis-status-active"><div class="bmis-status-dot"></div>Active</span></td>
                        <td>
                            <button class="bmis-btn-ghost bmis-btn-sm">View</button>
                        </td>
                    </tr>
                    <tr>
                        <td>Adelbert Orn Langosh</td>
                        <td>Barangay 1</td>
                        <td><span class="bmis-status-pending"><div class="bmis-status-dot"></div>Pending</span></td>
                        <td>
                            <button class="bmis-btn-ghost bmis-btn-sm">Edit</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Loading States Section --}}
        <div class="bmis-card mt-8">
            <div class="bmis-card-header">
                <h2 class="bmis-card-title">Loading States</h2>
            </div>
            <div class="bmis-card-body">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-4">Spinner</h4>
                        <div class="flex items-center gap-3">
                            <div class="bmis-loading-spinner"></div>
                            <span class="text-sm text-gray-600">Loading...</span>
                        </div>
                    </div>

                    <div>
                        <h4 class="font-semibold text-gray-700 mb-4">Skeleton Loading</h4>
                        <div class="space-y-3">
                            <div class="bmis-skeleton h-4 w-3/4"></div>
                            <div class="bmis-skeleton h-4 w-1/2"></div>
                            <div class="bmis-skeleton h-8 w-full"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
