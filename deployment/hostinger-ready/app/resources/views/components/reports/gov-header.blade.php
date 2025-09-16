@props([
    'title' => 'Government Report',
    'subtitle' => '',
    'classification' => 'PUBLIC',
    'showLogo' => true,
    'barangay' => null
])

<div class="gov-header">
    @if($showLogo)
    <div class="gov-logo">
        <!-- Manila City Logo -->
        <svg viewBox="0 0 100 100" width="60" height="60">
            <!-- Simplified Manila seal representation -->
            <circle cx="50" cy="50" r="48" fill="#0038A8" stroke="#C41E3A" stroke-width="3"/>
            <circle cx="50" cy="50" r="35" fill="#FCD116"/>
            <text x="50" y="45" text-anchor="middle" font-size="8" fill="#0038A8" font-weight="bold">MANILA</text>
            <text x="50" y="57" text-anchor="middle" font-size="6" fill="#0038A8">CITY</text>
        </svg>
    </div>
    @endif
    
    <div class="gov-header-content">
        <div class="gov-title">Republic of the Philippines</div>
        <div class="gov-subtitle">City of Manila</div>
        <div class="gov-department">
            @if($barangay)
                Barangay {{ $barangay }}
            @else
                Office of the City Mayor
            @endif
        </div>
        <div class="gov-department">Barangay Management Information System</div>
        
        @if($classification !== 'PUBLIC')
        <div style="position: absolute; top: 0; right: 0; background: #C41E3A; color: white; padding: 5px 10px; font-size: 9pt; font-weight: bold;">
            {{ $classification }}
        </div>
        @endif
    </div>
</div>

<div class="report-title">{{ $title }}</div>

@if($subtitle)
<div style="text-align: center; font-size: 12pt; color: #666; margin-bottom: 20px; font-style: italic;">
    {{ $subtitle }}
</div>
@endif

<div class="security-line"></div>
