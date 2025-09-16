@props(['data' => [], 'widget' => []])

<div class="space-y-6">
    @if(!empty($data['barangay_scope']))
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500">
                <span class="inline-flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>{{ $data['barangay_scope'] === 'system' ? 'System Wide' : 'Barangay Scoped' }}</span>
                </span>
            </div>
        </div>
    @endif

    <!-- Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Age Distribution Chart -->
        <div class="gov-card">
            <div class="gov-card-header">
                <h4 class="text-md font-medium text-gray-900">Age Distribution</h4>
                <p class="text-sm text-gray-600">Population breakdown by age groups</p>
            </div>
            <div class="gov-card-body">
                <div class="chart-container" style="height: 300px;">
                    <canvas id="widgetAgeDistributionChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Gender Distribution Chart -->
        <div class="gov-card">
            <div class="gov-card-header">
                <h4 class="text-md font-medium text-gray-900">Gender Distribution</h4>
                <p class="text-sm text-gray-600">Population breakdown by gender</p>
            </div>
            <div class="gov-card-body">
                <div class="chart-container" style="height: 300px;">
                    <canvas id="widgetGenderDistributionChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Monthly Registrations Chart -->
        <div class="gov-card lg:col-span-2">
            <div class="gov-card-header">
                <h4 class="text-md font-medium text-gray-900">Registration Trends</h4>
                <p class="text-sm text-gray-600">Monthly new resident registrations over the past year</p>
            </div>
            <div class="gov-card-body">
                <div class="chart-container" style="height: 300px;">
                    <canvas id="widgetMonthlyRegistrationsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Voter Status Chart -->
        <div class="gov-card">
            <div class="gov-card-header">
                <h4 class="text-md font-medium text-gray-900">Voter Registration Status</h4>
                <p class="text-sm text-gray-600">Registered vs non-registered voters</p>
            </div>
            <div class="gov-card-body">
                <div class="chart-container" style="height: 300px;">
                    <canvas id="widgetVoterStatusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Household Types Chart -->
        <div class="gov-card">
            <div class="gov-card-header">
                <h4 class="text-md font-medium text-gray-900">Household Types</h4>
                <p class="text-sm text-gray-600">Distribution by household classification</p>
            </div>
            <div class="gov-card-body">
                <div class="chart-container" style="height: 300px;">
                    <canvas id="widgetHouseholdTypesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    @can('programs.view')
        <!-- Program Analytics -->
        <div class="gov-card">
            <div class="gov-card-header">
                <h4 class="text-md font-medium text-gray-900">Program Enrollment</h4>
                <p class="text-sm text-gray-600">Active beneficiaries by program</p>
            </div>
            <div class="gov-card-body">
                <div class="chart-container" style="height: 400px;">
                    <canvas id="widgetProgramEnrollmentChart"></canvas>
                </div>
            </div>
        </div>
    @endcan
</div>
