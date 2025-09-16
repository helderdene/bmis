# BMIS Dashboard Layout & Styling Guide

## 🏛️ Dashboard Layout Structure

### Basic Layout Template
```blade
<x-app-with-sidebar>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Page Title</h1>
    </x-slot>

    <div class="space-y-6">
        <!-- Your content sections here -->
    </div>
</x-app-with-sidebar>
```

## 📋 Component Reference

### 1. Welcome/Header Cards
```blade
<div class="gov-card dashboard-welcome">
    <div class="gov-card-body">
        <div class="flex items-center space-x-4">
            <div class="flex-shrink-0">
                <div class="manila-logo">
                    <img src="{{ asset('images/Barangay.svg') }}" alt="Barangay Logo">
                </div>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-semibold text-gray-900">Module Title</h2>
                <p class="text-gray-600 mt-1">Manila City Government • Description</p>
            </div>
        </div>
    </div>
</div>
```

### 2. Statistics Cards
```blade
<div class="bmis-stat-card">
    <div class="bmis-stat-header">
        <div class="bmis-stat-icon" style="--icon-from: #3b82f6; --icon-to: #1d4ed8;">
            <svg class="w-6 h-6 text-white"><!-- icon --></svg>
        </div>
        <div class="bmis-stat-trend-up">
            <svg class="w-4 h-4"><!-- trend icon --></svg>
            +12%
        </div>
    </div>
    <div class="bmis-stat-number">2,543</div>
    <div class="bmis-stat-label">Total Records</div>
</div>
```

### 3. Regular Cards
```blade
<div class="bmis-card">
    <div class="bmis-card-header">
        <h3 class="bmis-card-title">Card Title</h3>
        <p class="bmis-card-subtitle">Card description</p>
    </div>
    <div class="bmis-card-body">
        <!-- Card content -->
    </div>
    <div class="bmis-card-footer">
        <!-- Actions and status -->
    </div>
</div>
```

### 4. Action Cards (Clickable)
```blade
<a href="#" class="action-card">
    <div class="flex items-center space-x-3">
        <div class="action-icon" style="--icon-from: #3B82F6; --icon-to: #1E40AF;">
            <svg class="w-6 h-6 text-white"><!-- icon --></svg>
        </div>
        <div class="flex-1">
            <p class="text-sm font-semibold text-gray-900">Action Title</p>
            <p class="text-xs text-gray-500 mt-1">Action description</p>
        </div>
    </div>
</a>
```

### 5. Data Tables
```blade
<div class="bmis-table">
    <div class="bmis-table-header">
        <h3 class="bmis-table-title">
            <svg class="w-5 h-5"><!-- icon --></svg>
            Table Title
        </h3>
        <p class="bmis-table-subtitle">Table description</p>
    </div>
    <table class="bmis-table">
        <thead>
            <tr>
                <th>Column 1</th>
                <th>Column 2</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Data 1</td>
                <td>Data 2</td>
                <td><button class="bmis-btn-ghost bmis-btn-sm">Action</button></td>
            </tr>
        </tbody>
    </table>
</div>
```

### 6. Forms
```blade
<div class="bmis-form-section">
    <div class="bmis-form-header">
        <h3 class="bmis-form-title">Form Title</h3>
        <p class="bmis-form-description">Form description</p>
    </div>
    <div class="bmis-form-body">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bmis-input-group">
                <label class="bmis-label bmis-label-required">Field Name</label>
                <input type="text" class="bmis-input" placeholder="Enter value">
                <div class="bmis-help-text">Help text here</div>
            </div>
        </div>
    </div>
</div>
```

## 🎨 Button Classes

| Button Type | Class | Usage |
|-------------|-------|-------|
| Primary | `bmis-btn-primary` | Main actions |
| Secondary | `bmis-btn-secondary` | Secondary actions |
| Success | `bmis-btn-success` | Positive actions |
| Warning | `bmis-btn-warning` | Caution actions |
| Danger | `bmis-btn-danger` | Destructive actions |
| Outline | `bmis-btn-outline` | Subtle actions |
| Ghost | `bmis-btn-ghost` | Minimal actions |

### Button Sizes
- Small: Add `bmis-btn-sm`
- Large: Add `bmis-btn-lg`
- Default: No size class needed

## 🏷️ Status Indicators

| Status | Class | Usage |
|--------|-------|-------|
| Active | `bmis-status-active` | Active/enabled items |
| Pending | `bmis-status-pending` | Awaiting action |
| Inactive | `bmis-status-inactive` | Disabled items |
| Error | `bmis-status-error` | Error states |

```blade
<span class="bmis-status-active">
    <div class="bmis-status-dot"></div>
    Active
</span>
```

## 🏆 Badges

| Badge Type | Class | Usage |
|------------|-------|-------|
| Primary | `bmis-badge-primary` | Default badges |
| Success | `bmis-badge-success` | Positive status |
| Warning | `bmis-badge-warning` | Warning status |
| Danger | `bmis-badge-danger` | Error status |
| Gray | `bmis-badge-gray` | Neutral status |

### Badge Sizes
- Default: No size class
- Large: Add `bmis-badge-lg`

## 🚨 Alert Components

| Alert Type | Class | Usage |
|------------|-------|-------|
| Success | `bmis-alert-success` | Success messages |
| Info | `bmis-alert-info` | Information |
| Warning | `bmis-alert-warning` | Warnings |
| Danger | `bmis-alert-danger` | Errors |

```blade
<div class="bmis-alert-success">
    <div class="bmis-alert-title">Success</div>
    <div class="bmis-alert-message">Operation completed successfully.</div>
</div>
```

## 📱 Responsive Grid Patterns

### Statistics Cards
```blade
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
    <!-- 1 column on mobile, 2 on tablet, 4 on desktop -->
</div>
```

### Two-Column Layout
```blade
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- 1 column on mobile/tablet, 2 on desktop -->
</div>
```

### Form Grids
```blade
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <!-- 1 column on mobile, 2 on tablet+ -->
</div>
```

## 🎨 Color System

### Government Colors
- **Primary Blue:** `gov-primary-*` (Philippine Blue)
- **Secondary Red:** `gov-secondary-*` (Philippine Red)
- **Accent Yellow:** `gov-accent-*` (Philippine Yellow)
- **Manila Blue:** `manila-blue`
- **Manila Gold:** `manila-gold`

### Status Colors
- **Success:** `success-*` (Green)
- **Warning:** `warning-*` (Orange/Yellow)
- **Danger:** `danger-*` (Red)

## 🔧 Form Components

| Component | Class | Usage |
|-----------|-------|-------|
| Input | `bmis-input` | Text inputs |
| Select | `bmis-select` | Dropdown selects |
| Textarea | `bmis-textarea` | Multi-line text |
| Label | `bmis-label` | Field labels |
| Required Label | `bmis-label-required` | Required field labels |
| Help Text | `bmis-help-text` | Helper text |
| Input Group | `bmis-input-group` | Field wrapper |

## 🏗️ Layout Utilities

| Utility | Class | Usage |
|---------|-------|-------|
| Soft Shadow | `bmis-shadow-soft` | Subtle shadows |
| Medium Shadow | `bmis-shadow-medium` | Standard shadows |
| Strong Shadow | `bmis-shadow-strong` | Prominent shadows |
| Primary Gradient | `bmis-gradient-primary` | Government blue gradient |
| Soft Gradient | `bmis-gradient-soft` | Subtle background |
| Text Gradient | `bmis-text-gradient` | Gradient text effect |

## 🔐 Permission-Based Content

```blade
@can('permission.name')
    <!-- Content for users with permission -->
@endcan

@if(auth()->user()->hasRole(['admin', 'super_admin']))
    <!-- Content for specific roles -->
@endif
```

## 💡 Best Practices

1. **Always use** `<x-app-with-sidebar>` for main layout
2. **Maintain spacing** with `space-y-6` on main container
3. **Use semantic HTML** structure
4. **Include proper icons** from Heroicons
5. **Test responsive behavior** on different screen sizes
6. **Apply permission checks** for sensitive content
7. **Maintain consistent spacing** with utility classes
8. **Use government colors** for official branding

## 📁 File Locations

- **Template:** `/resources/views/templates/dashboard-layout-template.blade.php`
- **Style Guide:** `/style-guide` (accessible when logged in)
- **CSS Components:** `/resources/css/app.css`
- **Tailwind Config:** `/tailwind.config.js`

## 🚀 Quick Start

1. Copy the dashboard template
2. Update page title and content sections
3. Replace sample data with real data
4. Add proper permission checks
5. Test responsive design
6. Build assets with `npm run build`

This guide provides everything you need to create professional, government-appropriate pages that match the BMIS dashboard styling! 🇵🇭
