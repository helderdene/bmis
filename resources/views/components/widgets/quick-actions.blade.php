@props(['data' => [], 'widget' => []])

<div class="grid grid-cols-1 gap-3">
    @if(!empty($data['actions']))
        @foreach($data['actions'] as $action)
            <a href="{{ $action['url'] }}" class="action-card">
                <div class="flex items-center space-x-3">
                    @php
                        $colorMap = [
                            'primary' => ['#3B82F6', '#1E40AF'],
                            'success' => ['#10B981', '#059669'],
                            'warning' => ['#F59E0B', '#D97706'],
                            'danger' => ['#EF4444', '#DC2626'],
                            'info' => ['#06B6D4', '#0891B2'],
                            'secondary' => ['#8B5CF6', '#7C3AED']
                        ];
                        
                        $iconMap = [
                            'user-plus' => 'M12 6v6m0 0v6m0-6h6m-6 0H6',
                            'search' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z',
                            'home' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                            'home-plus' => 'M19 14l-7 7m0 0l-7-7m7 7V3',
                            'chart' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m-8 0V6a2 2 0 00-2 2v6.036c0 .033 0 .084 0 .055l.07 10.933a2 2 0 002 2h12a2 2 0 002 2l.07-10.933c0-.029 0 .022 0-.055V8a2 2 0 00-2-2z'
                        ];
                        
                        $colors = $colorMap[$action['color']] ?? $colorMap['primary'];
                        $iconPath = $iconMap[$action['icon']] ?? $iconMap['user-plus'];
                    @endphp
                    <div class="action-icon" style="--icon-from: {{ $colors[0] }}; --icon-to: {{ $colors[1] }};">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconPath }}" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">{{ $action['title'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $action['description'] }}</p>
                    </div>
                </div>
            </a>
        @endforeach
    @else
        <div class="text-center py-8">
            <div class="text-gray-400 mb-4">
                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </div>
            <p class="text-gray-500 font-medium">No Quick Actions Available</p>
            <p class="text-gray-400 text-sm">Actions will appear based on your permissions</p>
        </div>
    @endif
</div>

