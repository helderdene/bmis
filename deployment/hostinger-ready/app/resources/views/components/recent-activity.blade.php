@props(['activities' => collect([])])

@php
    $iconMap = [
        'user' => 'M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6z',
        'user-plus' => 'M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6z M18 10h-4m0 0h-4m4 0v4m0-4V6',
        'user-edit' => 'M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6z M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z',
        'user-remove' => 'M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6z M18 10H14',
        'user-check' => 'M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6z M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z',
        'home' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        'home-plus' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6 M18 10h-4m0 0h-4m4 0v4m0-4V6',
        'home-edit' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6 M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z',
        'users' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a4 4 0 11-8 0 4 4 0 018 0z',
        'activity' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'
    ];
    
    $colorMap = [
        'primary' => 'gov-primary',
        'success' => 'success',
        'warning' => 'warning',
        'danger' => 'danger',
        'info' => 'blue',
        'gray' => 'gray'
    ];
@endphp

<div class="space-y-4">
    @if($activities->isEmpty())
        <div class="text-center py-8">
            <div class="text-gray-400 mb-4">
                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <p class="text-gray-500 font-medium">No recent activity</p>
            <p class="text-gray-400 text-sm">System activities will appear here</p>
        </div>
    @else
        @foreach($activities as $activity)
            <div class="activity-item">
                <div class="flex-shrink-0">
                    <div class="activity-icon bg-{{ $colorMap[$activity['color']] ?? 'gray' }}-100">
                        <svg class="w-4 h-4 text-{{ $colorMap[$activity['color']] ?? 'gray' }}-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="{{ $iconMap[$activity['icon']] ?? $iconMap['activity'] }}" />
                        </svg>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900">{{ $activity['description'] }}</p>
                    <p class="text-xs text-gray-500">{{ $activity['time_ago'] }} • {{ $activity['causer_name'] }}</p>
                </div>
            </div>
        @endforeach
        
        <div class="pt-2">
            <a href="{{ route('dashboard.activities') }}" class="text-sm text-gov-primary-600 hover:text-gov-primary-700 font-medium transition-colors duration-200">
                View all activity →
            </a>
        </div>
    @endif
</div>
