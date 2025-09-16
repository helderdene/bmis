<?php

namespace App\Http\Controllers;

use App\Services\DashboardWidgetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

/**
 * Dashboard Widget Controller
 * Handles CRUD operations for customizable dashboard widgets
 */
class DashboardWidgetController extends Controller
{
    private DashboardWidgetService $widgetService;

    public function __construct(DashboardWidgetService $widgetService)
    {
        $this->widgetService = $widgetService;
    }

    /**
     * Get user's current widget configuration
     */
    public function index(): JsonResponse
    {
        $user = Auth::user();
        $widgets = $this->widgetService->getUserWidgetConfig($user);
        
        return response()->json([
            'widgets' => $widgets,
            'categories' => $this->widgetService->getWidgetCategories(),
            'available_widgets' => $this->widgetService->getAvailableWidgets($user)
        ]);
    }

    /**
     * Get available widgets for customization
     */
    public function available(): JsonResponse
    {
        $user = Auth::user();
        $availableWidgets = $this->widgetService->getAvailableWidgets($user);
        $categories = $this->widgetService->getWidgetCategories();
        
        return response()->json([
            'widgets' => $availableWidgets,
            'categories' => $categories
        ]);
    }

    /**
     * Update user's widget configuration
     */
    public function update(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'widgets' => 'required|array',
            'widgets.*.id' => 'required|string',
            'widgets.*.enabled' => 'required|boolean',
            'widgets.*.position' => 'required|integer|min:1',
            'widgets.*.size' => 'sometimes|string|in:full-width,half-width,quarter-width,three-quarter'
        ]);

        try {
            // Convert array to indexed by widget ID
            $widgetConfig = collect($validated['widgets'])->keyBy('id')->toArray();
            
            $this->widgetService->updateUserWidgetConfig($user, $widgetConfig);
            
            return response()->json([
                'success' => true,
                'message' => 'Widget configuration updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update widget configuration: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reset user's widget configuration to defaults
     */
    public function reset(): JsonResponse
    {
        $user = Auth::user();
        
        try {
            $this->widgetService->resetUserWidgetConfig($user);
            
            return response()->json([
                'success' => true,
                'message' => 'Widget configuration reset to defaults',
                'widgets' => $this->widgetService->getUserWidgetConfig($user)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reset widget configuration: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get data for a specific widget
     */
    public function data(Request $request, string $widgetId): JsonResponse
    {
        $user = Auth::user();
        
        try {
            $data = $this->widgetService->getWidgetData($widgetId, $user);
            
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load widget data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle widget visibility
     */
    public function toggle(Request $request, string $widgetId): JsonResponse
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'enabled' => 'required|boolean'
        ]);

        try {
            $currentConfig = $user->preferences['dashboard_widgets'] ?? [];
            
            if (!isset($currentConfig[$widgetId])) {
                // Widget not in config, get default and modify
                $availableWidgets = $this->widgetService->getAvailableWidgets($user);
                $widget = $availableWidgets->firstWhere('id', $widgetId);
                
                if (!$widget) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Widget not found or not accessible'
                    ], 404);
                }
                
                $currentConfig[$widgetId] = [
                    'enabled' => $validated['enabled'],
                    'position' => $widget['default_position'],
                    'size' => $widget['size'],
                    'customized' => true
                ];
            } else {
                $currentConfig[$widgetId]['enabled'] = $validated['enabled'];
                $currentConfig[$widgetId]['customized'] = true;
            }
            
            $this->widgetService->updateUserWidgetConfig($user, $currentConfig);
            
            return response()->json([
                'success' => true,
                'message' => 'Widget visibility updated',
                'enabled' => $validated['enabled']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to toggle widget: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update widget position
     */
    public function reorder(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'widgets' => 'required|array',
            'widgets.*' => 'required|string'
        ]);

        try {
            $currentConfig = $user->preferences['dashboard_widgets'] ?? [];
            $availableWidgets = $this->widgetService->getAvailableWidgets($user)->keyBy('id');
            
            // Update positions based on new order
            foreach ($validated['widgets'] as $position => $widgetId) {
                if (!isset($currentConfig[$widgetId])) {
                    $widget = $availableWidgets[$widgetId] ?? null;
                    if ($widget) {
                        $currentConfig[$widgetId] = [
                            'enabled' => true,
                            'position' => $position + 1,
                            'size' => $widget['size'],
                            'customized' => true
                        ];
                    }
                } else {
                    $currentConfig[$widgetId]['position'] = $position + 1;
                    $currentConfig[$widgetId]['customized'] = true;
                }
            }
            
            $this->widgetService->updateUserWidgetConfig($user, $currentConfig);
            
            return response()->json([
                'success' => true,
                'message' => 'Widget order updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reorder widgets: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export user's widget configuration
     */
    public function export(): JsonResponse
    {
        $user = Auth::user();
        $config = $this->widgetService->getUserWidgetConfig($user);
        
        return response()->json([
            'success' => true,
            'config' => $config,
            'exported_at' => now()->toISOString(),
            'user' => $user->only(['id', 'name', 'email'])
        ]);
    }

    /**
     * Import widget configuration
     */
    public function import(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'config' => 'required|array',
            'merge' => 'boolean'
        ]);

        try {
            $merge = $validated['merge'] ?? false;
            $importConfig = $validated['config'];
            
            if ($merge) {
                $currentConfig = $user->preferences['dashboard_widgets'] ?? [];
                $importConfig = array_merge($currentConfig, $importConfig);
            }
            
            // Validate that all widgets in config are available to user
            $availableWidgets = $this->widgetService->getAvailableWidgets($user)->pluck('id')->toArray();
            $validConfig = collect($importConfig)->filter(function ($config, $widgetId) use ($availableWidgets) {
                return in_array($widgetId, $availableWidgets);
            })->toArray();
            
            $this->widgetService->updateUserWidgetConfig($user, $validConfig);
            
            return response()->json([
                'success' => true,
                'message' => 'Widget configuration imported successfully',
                'imported_widgets' => count($validConfig),
                'skipped_widgets' => count($importConfig) - count($validConfig)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to import configuration: ' . $e->getMessage()
            ], 500);
        }
    }
}
