{{-- BMIS Dashboard Layout Template --}}
{{-- Copy this template to create new pages with the same layout and styling as the dashboard --}}

<x-app-with-sidebar>
    {{-- Page Header Section --}}
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Your Page Title</h1>
    </x-slot>

    {{-- Main Content Area with spacing --}}
    <div class="space-y-6">
        
        {{-- 1. Welcome/Header Card --}}
        <div class="gov-card dashboard-welcome">
            <div class="gov-card-body">
                <div class="flex items-center space-x-4">
                    {{-- Manila Logo --}}
                    <div class="flex-shrink-0">
                        <div class="manila-logo">
                            <img src="{{ asset('images/Barangay.svg') }}" alt="Barangay Logo" class="w-full h-full object-contain">
                        </div>
                    </div>
                    {{-- Content --}}
                    <div class="flex-1">
                        <h2 class="text-xl font-semibold text-gray-900">
                            Your Module Title
                        </h2>
                        <p class="text-gray-600 mt-1">
                            Manila City Government • Your Module Description
                        </p>
                        <div class="mt-3 flex items-center space-x-4 text-sm text-gray-500">
                            <div class="flex items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>{{ auth()->user()->position ?? 'System User' }}</span>
                            </div>
                            @if(auth()->user()->last_login_at)
                                <div class="flex items-center space-x-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Last login: {{ auth()->user()->last_login_at->diffForHumans() }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Statistics Cards Section --}}
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-4">Overview Statistics</h3>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Statistics Card 1 --}}
                <div class="bmis-stat-card">
                    <div class="bmis-stat-header">
                        <div class="bmis-stat-icon" style="--icon-from: #3b82f6; --icon-to: #1d4ed8;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div class="bmis-stat-trend-up">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            +12%
                        </div>
                    </div>
                    <div class="bmis-stat-number">2,543</div>
                    <div class="bmis-stat-label">Total Records</div>
                </div>

                {{-- Statistics Card 2 --}}
                <div class="bmis-stat-card">
                    <div class="bmis-stat-header">
                        <div class="bmis-stat-icon" style="--icon-from: #10b981; --icon-to: #059669;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </div>
                        <div class="bmis-stat-trend-up">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            +5%
                        </div>
                    </div>
                    <div class="bmis-stat-number">847</div>
                    <div class="bmis-stat-label">Active Items</div>
                </div>

                {{-- Statistics Card 3 --}}
                <div class="bmis-stat-card">
                    <div class="bmis-stat-header">
                        <div class="bmis-stat-icon" style="--icon-from: #f59e0b; --icon-to: #d97706;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="bmis-stat-trend-down">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                            </svg>
                            -3%
                        </div>
                    </div>
                    <div class="bmis-stat-number">23</div>
                    <div class="bmis-stat-label">Pending Items</div>
                </div>

                {{-- Statistics Card 4 --}}
                <div class="bmis-stat-card">
                    <div class="bmis-stat-header">
                        <div class="bmis-stat-icon" style="--icon-from: #8b5cf6; --icon-to: #7c3aed;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div class="bmis-stat-trend-up">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            +8%
                        </div>
                    </div>
                    <div class="bmis-stat-number">156</div>
                    <div class="bmis-stat-label">Completed</div>
                </div>
            </div>
        </div>

        {{-- 3. Two-Column Section: Quick Actions & Recent Activity --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Quick Actions Card --}}
            <div class="bmis-card">
                <div class="bmis-card-header">
                    <h3 class="bmis-card-title">Quick Actions</h3>
                    <p class="bmis-card-subtitle">Common tasks and operations</p>
                </div>
                <div class="bmis-card-body">
                    <div class="grid grid-cols-1 gap-3">
                        {{-- Action Card 1 --}}
                        <a href="#" class="action-card">
                            <div class="flex items-center space-x-3">
                                <div class="action-icon" style="--icon-from: #3B82F6; --icon-to: #1E40AF;">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-900">Create New Record</p>
                                    <p class="text-xs text-gray-500 mt-1">Add a new item to the system</p>
                                </div>
                            </div>
                        </a>

                        {{-- Action Card 2 --}}
                        <a href="#" class="action-card">
                            <div class="flex items-center space-x-3">
                                <div class="action-icon" style="--icon-from: #10B981; --icon-to: #059669;">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-900">Search Records</p>
                                    <p class="text-xs text-gray-500 mt-1">Find and manage existing records</p>
                                </div>
                            </div>
                        </a>

                        {{-- Action Card 3 --}}
                        <a href="#" class="action-card">
                            <div class="flex items-center space-x-3">
                                <div class="action-icon" style="--icon-from: #F97316; --icon-to: #EA580C;">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-900">Generate Reports</p>
                                    <p class="text-xs text-gray-500 mt-1">Create data analysis reports</p>
                                </div>
                            </div>
                        </a>

                        {{-- Action Card 4 --}}
                        <a href="#" class="action-card">
                            <div class="flex items-center space-x-3">
                                <div class="action-icon" style="--icon-from: #8B5CF6; --icon-to: #7C3AED;">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-900">Export Data</p>
                                    <p class="text-xs text-gray-500 mt-1">Download records for external use</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Recent Activity Card --}}
            <div class="bmis-card">
                <div class="bmis-card-header">
                    <h3 class="bmis-card-title">Recent Activity</h3>
                    <p class="bmis-card-subtitle">Latest system actions and updates</p>
                </div>
                <div class="bmis-card-body">
                    <div class="space-y-4">
                        {{-- Activity Item 1 --}}
                        <div class="activity-item">
                            <div class="flex-shrink-0">
                                <div class="activity-icon bg-gov-primary-100">
                                    <svg class="w-4 h-4 text-gov-primary-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900">New record created</p>
                                <p class="text-xs text-gray-500">2 hours ago • Sample Record Name</p>
                            </div>
                        </div>

                        {{-- Activity Item 2 --}}
                        <div class="activity-item">
                            <div class="flex-shrink-0">
                                <div class="activity-icon bg-success-100">
                                    <svg class="w-4 h-4 text-success-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900">Data updated successfully</p>
                                <p class="text-xs text-gray-500">4 hours ago • System Update</p>
                            </div>
                        </div>

                        {{-- Activity Item 3 --}}
                        <div class="activity-item">
                            <div class="flex-shrink-0">
                                <div class="activity-icon bg-warning-100">
                                    <svg class="w-4 h-4 text-warning-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900">Report generated</p>
                                <p class="text-xs text-gray-500">1 day ago • Monthly Summary</p>
                            </div>
                        </div>

                        {{-- View All Link --}}
                        <div class="pt-2">
                            <a href="#" class="text-sm text-gov-primary-600 hover:text-gov-primary-700 font-medium">
                                View all activity →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. Data Table Section --}}
        <div class="bmis-table">
            <div class="bmis-table-header">
                <div>
                    <h3 class="bmis-table-title">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Recent Records
                    </h3>
                    <p class="bmis-table-subtitle">Latest entries in the system</p>
                </div>
            </div>
            <table class="bmis-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sample Record 1</td>
                        <td><span class="bmis-status-active"><div class="bmis-status-dot"></div>Active</span></td>
                        <td>2025-01-01</td>
                        <td>
                            <button class="bmis-btn-ghost bmis-btn-sm">View</button>
                        </td>
                    </tr>
                    <tr>
                        <td>Sample Record 2</td>
                        <td><span class="bmis-status-pending"><div class="bmis-status-dot"></div>Pending</span></td>
                        <td>2025-01-02</td>
                        <td>
                            <button class="bmis-btn-ghost bmis-btn-sm">Edit</button>
                        </td>
                    </tr>
                    <tr>
                        <td>Sample Record 3</td>
                        <td><span class="bmis-status-active"><div class="bmis-status-dot"></div>Active</span></td>
                        <td>2025-01-03</td>
                        <td>
                            <button class="bmis-btn-ghost bmis-btn-sm">View</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- 5. Additional Information Card (Admin Only) --}}
        @if(auth()->user()->hasRole(['super_admin', 'admin']))
            <div class="bmis-card">
                <div class="bmis-card-header">
                    <h3 class="bmis-card-title">System Information</h3>
                    <p class="bmis-card-subtitle">Administrative overview and system metrics</p>
                </div>
                <div class="bmis-card-body">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="text-2xl font-semibold text-success-600">98.5%</div>
                            <div class="text-sm text-gray-500">System Uptime</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-semibold text-gov-primary-600">2.3GB</div>
                            <div class="text-sm text-gray-500">Database Size</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-semibold text-warning-600">5</div>
                            <div class="text-sm text-gray-500">Pending Actions</div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- 6. Form Section (Optional) --}}
        <div class="bmis-form-section">
            <div class="bmis-form-header">
                <h3 class="bmis-form-title">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Quick Form
                </h3>
                <p class="bmis-form-description">Sample form using BMIS styling components</p>
            </div>
            <div class="bmis-form-body">
                <form class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bmis-input-group">
                            <label class="bmis-label bmis-label-required">Name</label>
                            <input type="text" class="bmis-input" placeholder="Enter name">
                            <div class="bmis-help-text">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Enter the full name
                            </div>
                        </div>

                        <div class="bmis-input-group">
                            <label class="bmis-label">Status</label>
                            <select class="bmis-select">
                                <option>Select status</option>
                                <option>Active</option>
                                <option>Pending</option>
                                <option>Inactive</option>
                            </select>
                        </div>

                        <div class="bmis-input-group col-span-full">
                            <label class="bmis-label">Description</label>
                            <textarea class="bmis-textarea" placeholder="Enter description"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" class="bmis-btn-secondary">Cancel</button>
                        <button type="submit" class="bmis-btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-with-sidebar>

{{-- 
COPY GUIDE:
============

To use this dashboard layout template for your own pages:

1. BASIC STRUCTURE:
   - Always use <x-app-with-sidebar> as the main layout wrapper
   - Use <x-slot name="header"> for the page title
   - Wrap content in <div class="space-y-6"> for consistent spacing

2. CARD COMPONENTS:
   - Welcome card: Use "gov-card dashboard-welcome" classes
   - Regular cards: Use "bmis-card" with "bmis-card-header" and "bmis-card-body"
   - Data tables: Use "bmis-table" structure

3. STATISTICS:
   - Use "bmis-stat-card" for metric displays
   - Include icons with gradient backgrounds using CSS variables
   - Add trend indicators with "bmis-stat-trend-up" or "bmis-stat-trend-down"

4. QUICK ACTIONS:
   - Use "action-card" class for clickable action items
   - Include colored icons using CSS variables (--icon-from, --icon-to)
   - Structure: icon + title + description

5. FORM STYLING:
   - Use "bmis-form-section" wrapper
   - Apply "bmis-input", "bmis-select", "bmis-textarea" for form controls
   - Use "bmis-label" and "bmis-help-text" for labels and help text

6. BUTTONS:
   - Primary actions: "bmis-btn-primary"
   - Secondary actions: "bmis-btn-secondary"
   - Ghost buttons: "bmis-btn-ghost"
   - Small buttons: Add "bmis-btn-sm"

7. STATUS INDICATORS:
   - Active: "bmis-status-active"
   - Pending: "bmis-status-pending"
   - Inactive: "bmis-status-inactive"
   - Error: "bmis-status-error"

8. ALERTS:
   - Success: "bmis-alert-success"
   - Info: "bmis-alert-info"
   - Warning: "bmis-alert-warning"
   - Danger: "bmis-alert-danger"

9. RESPONSIVE GRID:
   - Statistics: grid-cols-1 sm:grid-cols-2 lg:grid-cols-4
   - Two columns: grid-cols-1 lg:grid-cols-2
   - Forms: grid-cols-1 md:grid-cols-2

10. PERMISSIONS:
    - Use @can() directives to show/hide content based on user permissions
    - Use @if(auth()->user()->hasRole()) for role-based content

Remember to:
- Include proper icons from Heroicons
- Use semantic HTML structure
- Maintain consistent spacing with space-y-* classes
- Test responsive behavior on different screen sizes
- Apply proper accessibility attributes when needed
--}}
