<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Household Distribution Report - BMIS</title>
    <style>
        /* Philippine Government Official Report Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @page {
            size: A4;
            margin: 0.5in;
            font-family: "Times New Roman", serif;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 11pt;
            line-height: 1.3;
            color: #000;
            background: white;
        }

        /* Government Header */
        .gov-header {
            display: table;
            width: 100%;
            margin-bottom: 30px;
            page-break-inside: avoid;
        }

        .gov-header-content {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
            position: relative;
        }

        .gov-logo {
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 80px;
            height: 80px;
        }

        .gov-title {
            font-size: 14pt;
            font-weight: bold;
            color: #0B1426;
            margin-bottom: 2px;
            text-transform: uppercase;
        }

        .gov-subtitle {
            font-size: 12pt;
            color: #0B1426;
            margin-bottom: 2px;
        }

        .gov-department {
            font-size: 11pt;
            color: #0B1426;
            margin-bottom: 15px;
        }

        .report-title {
            font-size: 16pt;
            font-weight: bold;
            color: #C41E3A;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-top: 3px solid #0038A8;
            border-bottom: 3px solid #FCD116;
            padding: 10px 0;
            margin: 20px 0;
            text-align: center;
        }

        /* Statistics Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin: 20px 0;
            page-break-inside: avoid;
        }

        .stat-card {
            border: 2px solid #0038A8;
            border-radius: 5px;
            padding: 15px;
            text-align: center;
            background: #f8f9fa;
        }

        .stat-number {
            font-size: 20pt;
            font-weight: bold;
            color: #C41E3A;
            display: block;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 9pt;
            color: #0B1426;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Report Metadata */
        .report-meta {
            display: table;
            width: 100%;
            margin-bottom: 25px;
            font-size: 10pt;
            border: 1px solid #ddd;
            page-break-inside: avoid;
        }

        .report-meta-row {
            display: table-row;
        }

        .report-meta-label {
            display: table-cell;
            background: #f8f9fa;
            padding: 8px 12px;
            font-weight: bold;
            border-bottom: 1px solid #ddd;
            width: 25%;
        }

        .report-meta-value {
            display: table-cell;
            padding: 8px 12px;
            border-bottom: 1px solid #ddd;
            border-left: 1px solid #ddd;
        }

        /* Data Tables */
        .breakdown-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 10pt;
        }

        .breakdown-table th {
            background: #0038A8 !important;
            color: white !important;
            font-weight: bold;
            padding: 12px 8px;
            text-align: center;
            border: 1px solid #002d7a;
            font-size: 10pt;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .breakdown-table td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: center;
            vertical-align: middle;
        }

        .breakdown-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        .section {
            margin: 30px 0;
            page-break-inside: avoid;
        }

        .section-title {
            font-size: 14pt;
            font-weight: bold;
            color: #0038A8;
            margin-bottom: 15px;
            text-transform: uppercase;
            border-bottom: 2px solid #0038A8;
            padding-bottom: 5px;
        }

        /* Security and Watermark */
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 72pt;
            color: rgba(196, 30, 58, 0.1);
            font-weight: bold;
            z-index: -1;
            pointer-events: none;
            user-select: none;
        }

        .security-line {
            border-top: 2px solid #C41E3A;
            margin: 20px 0;
            position: relative;
        }

        .security-line::before {
            content: "OFFICIAL GOVERNMENT DOCUMENT";
            position: absolute;
            top: -8px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            padding: 0 15px;
            font-size: 8pt;
            color: #C41E3A;
            font-weight: bold;
        }

        /* Utility Analysis */
        .utility-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 20px 0;
        }

        .utility-section {
            border: 1px solid #ddd;
            border-radius: 5px;
            overflow: hidden;
        }

        .utility-title {
            background: #0038A8;
            color: white;
            padding: 10px;
            font-weight: bold;
            text-align: center;
            font-size: 11pt;
        }

        .utility-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 12px;
            border-bottom: 1px solid #eee;
            font-size: 10pt;
        }

        .utility-item:last-child {
            border-bottom: none;
        }

        .utility-item:nth-child(even) {
            background: #f8f9fa;
        }

        /* Footer */
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #0038A8;
            text-align: center;
            font-size: 10pt;
            color: #666;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .utility-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Watermark for security -->
    <div class="watermark">BMIS</div>

    <!-- Government Header -->
    <div class="gov-header">
        <div class="gov-logo">
            <!-- Government Logo - Basic HTML -->
            <div style="width: 80px; height: 80px; border: 4px solid #0038A8; background: #0038A8; color: white; text-align: center; font-weight: bold; font-size: 10px; line-height: 72px;">
                BARANGAY<br/>
                <span style="font-size: 8px;">LOGO</span>
            </div>
        </div>
        
        <div class="gov-header-content">
            <div class="gov-title">Republic of the Philippines</div>
            <div class="gov-subtitle">City of Manila</div>
            <div class="gov-department">
                @if(isset($distributionData['barangay_name']) && $distributionData['barangay_name'])
                    Barangay {{ $distributionData['barangay_name'] }}
                @else
                    Office of the City Mayor
                @endif
            </div>
            <div class="gov-department">Barangay Management Information System</div>
        </div>
    </div>

    <div class="report-title">Household Distribution Report</div>
    <div style="text-align: center; font-size: 12pt; color: #666; margin-bottom: 20px; font-style: italic;">
        Housing and Economic Analysis
    </div>

    <div class="security-line"></div>
        
    <!-- Report Metadata -->
    <div class="report-meta">
        <div class="report-meta-row">
            <div class="report-meta-label">Report Type</div>
            <div class="report-meta-value">Household Distribution Analysis</div>
        </div>
        
        <div class="report-meta-row">
            <div class="report-meta-label">Geographic Scope</div>
            <div class="report-meta-value">{{ str_replace('Barangay: ', '', $distributionData['scope'] ?? 'City-wide') }}</div>
        </div>
        
        <div class="report-meta-row">
            <div class="report-meta-label">Total Records</div>
            <div class="report-meta-value">{{ number_format($distributionData['total_households'] ?? 0) }}</div>
        </div>
        
        <div class="report-meta-row">
            <div class="report-meta-label">Generation Date</div>
            <div class="report-meta-value">{{ now()->format('F j, Y \a\t g:i A') }}</div>
        </div>
        
        <div class="report-meta-row">
            <div class="report-meta-label">Generated By</div>
            <div class="report-meta-value">{{ auth()->user()->name ?? 'System' }}</div>
        </div>
    </div>
    
    <!-- Household Statistics Overview -->
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-number">{{ number_format($distributionData['total_households'] ?? 0) }}</span>
            <span class="stat-label">Total Households</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ number_format($distributionData['summary_stats']['average_household_size'] ?? 0, 1) }}</span>
            <span class="stat-label">Avg. Members</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ number_format($distributionData['summary_stats']['total_population'] ?? 0) }}</span>
            <span class="stat-label">Total Population</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ count($distributionData['income_brackets'] ?? []) }}</span>
            <span class="stat-label">Income Brackets</span>
        </div>
    </div>

    <!-- Household Type Distribution -->
    @if(!empty($distributionData['household_types']))
    <div class="section">
        <div class="section-title">Household Type Distribution</div>
        <table class="breakdown-table">
            <thead>
                <tr>
                    <th>Household Type</th>
                    <th>Count</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($distributionData['household_types'] as $type)
                    @php
                        $percentage = $distributionData['total_households'] > 0 ? round(($type['count'] / $distributionData['total_households']) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td>{{ ucwords(str_replace('_', ' ', $type['household_type'])) }}</td>
                        <td>{{ number_format($type['count']) }}</td>
                        <td>{{ $percentage }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Income Distribution -->
    @if(!empty($distributionData['income_brackets']))
    <div class="section">
        <div class="section-title">Income Distribution</div>
        <table class="breakdown-table">
            <thead>
                <tr>
                    <th>Income Bracket</th>
                    <th>Households</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($distributionData['income_brackets'] as $income)
                    @php
                        $percentage = $distributionData['total_households'] > 0 ? round(($income['count'] / $distributionData['total_households']) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td>{{ $income['income_bracket'] }}</td>
                        <td>{{ number_format($income['count']) }}</td>
                        <td>{{ $percentage }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Member Count Distribution -->
    @if(!empty($distributionData['member_size_distribution']))
    <div class="section">
        <div class="section-title">Household Size Distribution</div>
        <table class="breakdown-table">
            <thead>
                <tr>
                    <th>Number of Members</th>
                    <th>Households</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($distributionData['member_size_distribution'] as $size)
                    @php
                        $percentage = $distributionData['total_households'] > 0 ? round(($size['count'] / $distributionData['total_households']) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td>{{ $size['member_count'] }} {{ $size['member_count'] == 1 ? 'member' : 'members' }}</td>
                        <td>{{ number_format($size['count']) }}</td>
                        <td>{{ $percentage }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Zone Distribution -->
    @if(!empty($distributionData['zone_distribution']))
    <div class="section">
        <div class="section-title">Households by Zone</div>
        <table class="breakdown-table">
            <thead>
                <tr>
                    <th>Zone</th>
                    <th>Households</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach(collect($distributionData['zone_distribution'])->sortByDesc('count')->take(10) as $zone)
                    @php
                        $percentage = $distributionData['total_households'] > 0 ? round(($zone['count'] / $distributionData['total_households']) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td>Zone {{ $zone['zone'] }}</td>
                        <td>{{ number_format($zone['count']) }}</td>
                        <td>{{ $percentage }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Utility Analysis -->
    @if(!empty($distributionData['utility_analysis']))
    <div class="section">
        <div class="section-title">Utility Infrastructure Analysis</div>
        <div class="utility-grid">
            <!-- Water Sources -->
            <div class="utility-section">
                <div class="utility-title">Water Sources</div>
                @foreach(collect($distributionData['utility_analysis']['water_sources'])->take(8) as $source)
                    <div class="utility-item">
                        <span>{{ ucwords(str_replace('_', ' ', $source['water_source'])) }}</span>
                        <span>{{ number_format($source['count']) }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Electricity Sources -->
            <div class="utility-section">
                <div class="utility-title">Electricity Sources</div>
                @foreach(collect($distributionData['utility_analysis']['electricity_sources'])->take(8) as $source)
                    <div class="utility-item">
                        <span>{{ ucwords(str_replace('_', ' ', $source['electricity_source'])) }}</span>
                        <span>{{ number_format($source['count']) }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Sanitation Types -->
            <div class="utility-section">
                <div class="utility-title">Sanitation Types</div>
                @foreach(collect($distributionData['utility_analysis']['sanitation_types'])->take(8) as $type)
                    <div class="utility-item">
                        <span>{{ ucwords(str_replace('_', ' ', $type['sanitation_type'])) }}</span>
                        <span>{{ number_format($type['count']) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Government Footer -->
    <div style="page-break-before: always;"></div>
    <div class="footer">
        <div style="border-top: 2px solid #0038A8; padding-top: 15px; margin-top: 40px;">
            <div style="font-weight: bold; color: #C41E3A; margin-bottom: 10px;">PUBLIC DOCUMENT</div>
            
            <!-- Certification Section -->
            <div style="text-align: center; margin-bottom: 30px; font-weight: bold; font-size: 12pt;">
                CERTIFICATION
            </div>
            
            <div style="margin-bottom: 20px; font-size: 10pt; text-align: justify; line-height: 1.4;">
                This is to certify that the information contained in this report is true and accurate 
                based on the records maintained by the Barangay Management Information System (BMIS) 
                as of {{ now()->format('F j, Y') }}. This document is issued for official purposes only.
            </div>
            
            <!-- Signatures -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 30px;">
                <div style="text-align: center; border-top: 1px solid #000; padding-top: 10px;">
                    <div style="height: 40px; margin-bottom: 10px;"></div>
                    <div style="font-weight: bold; font-size: 11pt; margin-bottom: 2px;">Housing Data Analyst</div>
                    <div style="font-size: 10pt; color: #666; font-style: italic;">Prepared by</div>
                    <div style="font-size: 9pt; margin-top: 5px;">
                        Date: {{ now()->format('m/d/Y') }}
                    </div>
                </div>
                
                <div style="text-align: center; border-top: 1px solid #000; padding-top: 10px;">
                    <div style="height: 40px; margin-bottom: 10px;"></div>
                    <div style="font-weight: bold; font-size: 11pt; margin-bottom: 2px;">Barangay Captain</div>
                    <div style="font-size: 10pt; color: #666; font-style: italic;">Approved by</div>
                    <div style="font-size: 9pt; margin-top: 5px;">
                        Date: _______________
                    </div>
                </div>
            </div>
            
            <!-- Legal Notice -->
            <div style="margin-top: 30px; padding: 15px; border: 1px solid #ddd; background: #f8f9fa; font-size: 9pt;">
                <strong>Notice:</strong> This document contains information collected and maintained under 
                the authority of Republic Act No. 10173 (Data Privacy Act of 2012). Unauthorized disclosure, 
                copying, or distribution of this document is strictly prohibited and may result in 
                legal prosecution.
            </div>
            
            <!-- Generation Details -->
            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 8pt; margin-top: 20px; border-top: 1px solid #ddd; padding-top: 10px;">
                <div>
                    Generated by: BMIS v1.0<br>
                    Date: {{ now()->format('F j, Y \a\t g:i A') }}
                </div>
                <div style="text-align: center;">
                    <strong>Barangay Management Information System</strong><br>
                    City of Manila, Philippines
                </div>
                <div style="text-align: right;">
                    Document ID: {{ strtoupper(uniqid('BMIS-')) }}<br>
                    Classification: PUBLIC
                </div>
            </div>
        </div>
    </div>
</body>
</html>