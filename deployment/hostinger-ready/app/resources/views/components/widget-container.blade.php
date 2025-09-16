@props([
    'widget' => [],
    'data' => [],
    'customizable' => true,
    'position' => 1
])

@php
    $sizeClasses = [
        'full-width' => 'col-span-full',
        'half-width' => 'lg:col-span-1',
        'quarter-width' => 'lg:col-span-1 xl:col-span-1',
        'three-quarter' => 'lg:col-span-3'
    ];
    
    $sizeClass = $sizeClasses[$widget['size'] ?? 'full-width'] ?? 'col-span-full';
@endphp

<div class="widget-container {{ $sizeClass }}" 
     data-widget-id="{{ $widget['id'] }}" 
     data-position="{{ $position }}"
     @if($customizable) 
        data-customizable="true" 
        draggable="true"
     @endif>
     
    <div class="gov-card widget-card {{ $widget['category'] }}-widget">
        @if($customizable)
            <!-- Widget Header with Controls -->
            <div class="widget-header">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="widget-drag-handle cursor-move opacity-50 hover:opacity-100 transition-opacity">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">{{ $widget['name'] }}</h3>
                            <p class="text-sm text-gray-600">{{ $widget['description'] }}</p>
                        </div>
                    </div>
                    
                    <div class="widget-controls flex items-center space-x-2">
                        <!-- Refresh Widget -->
                        <button type="button" 
                                class="widget-refresh p-1 text-gray-400 hover:text-gray-600 transition-colors"
                                data-widget-id="{{ $widget['id'] }}"
                                title="Refresh widget data">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </button>
                        
                        <!-- Widget Settings -->
                        <button type="button" 
                                class="widget-settings p-1 text-gray-400 hover:text-gray-600 transition-colors"
                                data-widget-id="{{ $widget['id'] }}"
                                title="Widget settings">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                        
                        <!-- Hide/Minimize Widget -->
                        <button type="button" 
                                class="widget-toggle p-1 text-gray-400 hover:text-gray-600 transition-colors"
                                data-widget-id="{{ $widget['id'] }}"
                                title="Hide widget">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @else
            <!-- Static Header -->
            <div class="gov-card-header">
                <h3 class="text-lg font-medium text-gray-900">{{ $widget['name'] }}</h3>
                <p class="text-sm text-gray-600">{{ $widget['description'] }}</p>
            </div>
        @endif
        
        <!-- Widget Content -->
        <div class="widget-content gov-card-body" data-loading="false">
            <!-- Loading State -->
            <div class="widget-loading hidden">
                <div class="flex items-center justify-center py-8">
                    <div class="flex items-center space-x-3 text-gray-500">
                        <svg class="animate-spin w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span class="text-sm font-medium">Loading widget data...</span>
                    </div>
                </div>
            </div>
            
            <!-- Error State -->
            <div class="widget-error hidden">
                <div class="text-center py-8">
                    <div class="text-red-400 mb-4">
                        <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <p class="text-red-600 font-medium">Failed to load widget</p>
                    <p class="text-red-500 text-sm">Please try refreshing the widget</p>
                </div>
            </div>
            
            <!-- Actual Content -->
            <div class="widget-data">
                @if($widget['component'] && view()->exists("components.widgets.{$widget['component']}"))
                    <x-dynamic-component :component="'widgets.' . $widget['component']" :data="$data" :widget="$widget" />
                @else
                    <!-- Fallback Content -->
                    <div class="text-center py-8">
                        <div class="text-gray-400 mb-4">
                            <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 9a2 2 0 00-2 2v2a2 2 0 002 2m0 0h14m-14 0v2a2 2 0 002 2h3m-5-6v6m5-6v6m5-6v6" />
                            </svg>
                        </div>
                        <p class="text-gray-500 font-medium">{{ $widget['name'] }}</p>
                        <p class="text-gray-400 text-sm">Widget content will appear here</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.widget-container {
    transition: all 0.2s ease;
}

.widget-container[data-customizable="true"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.widget-container.dragging {
    opacity: 0.5;
    transform: rotate(5deg);
}

.widget-header {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #E5E7EB;
    background: linear-gradient(135deg, #F9FAFB 0%, #F3F4F6 100%);
    border-radius: 0.75rem 0.75rem 0 0;
}

.widget-drag-handle {
    cursor: move;
}

.widget-drag-handle:hover {
    cursor: grab;
}

.widget-drag-handle:active {
    cursor: grabbing;
}

.widget-controls button {
    padding: 0.25rem;
    border-radius: 0.375rem;
    transition: all 0.2s ease;
}

.widget-controls button:hover {
    background-color: rgba(0, 0, 0, 0.05);
}

.overview-widget .gov-card {
    border-left: 4px solid #3B82F6;
}

.analytics-widget .gov-card {
    border-left: 4px solid #10B981;
}

.navigation-widget .gov-card {
    border-left: 4px solid #F59E0B;
}

.monitoring-widget .gov-card {
    border-left: 4px solid #EF4444;
}

.programs-widget .gov-card {
    border-left: 4px solid #8B5CF6;
}

.workflow-widget .gov-card {
    border-left: 4px solid #06B6D4;
}

.administration-widget .gov-card {
    border-left: 4px solid #6B7280;
}
</style>
@endpush
