<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Population Summary Report - BMIS</title>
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
                @if(isset($summaryData['barangay_name']) && $summaryData['barangay_name'])
                    Barangay {{ $summaryData['barangay_name'] }}
                @else
                    Office of the City Mayor
                @endif
            </div>
            <div class="gov-department">Barangay Management Information System</div>
        </div>
    </div>

    <div class="report-title">Population Summary Report</div>
    <div style="text-align: center; font-size: 12pt; color: #666; margin-bottom: 20px; font-style: italic;">
        Demographic Analysis and Statistical Overview
    </div>

    <div class="security-line"></div>
        
    <!-- Report Metadata -->
    <div class="report-meta">
        <div class="report-meta-row">
            <div class="report-meta-label">Report Type</div>
            <div class="report-meta-value">Population Demographics Analysis</div>
        </div>
        
        <div class="report-meta-row">
            <div class="report-meta-label">Geographic Scope</div>
            <div class="report-meta-value">{{ str_replace('Barangay: ', '', $summaryData['scope'] ?? 'City-wide') }}</div>
        </div>
        
        <div class="report-meta-row">
            <div class="report-meta-label">Total Records</div>
            <div class="report-meta-value">{{ number_format($summaryData['total_population'] ?? 0) }}</div>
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
    
    <!-- Population Statistics Overview -->
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-number">{{ number_format($summaryData['total_population'] ?? 0) }}</span>
            <span class="stat-label">Total Population</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ number_format($summaryData['household_stats']['total_households'] ?? 0) }}</span>
            <span class="stat-label">Total Households</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ number_format($summaryData['special_categories']['senior_citizens'] ?? 0) }}</span>
            <span class="stat-label">Senior Citizens</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ number_format($summaryData['special_categories']['registered_voters'] ?? 0) }}</span>
            <span class="stat-label">Registered Voters</span>
        </div>
    </div>

    <!-- Age Distribution -->
    @if(!empty($summaryData['age_groups']))
    <div class="section">
        <div class="section-title">Age Distribution Analysis</div>
        <table class="breakdown-table">
            <thead>
                <tr>
                    <th>Age Group</th>
                    <th>Population</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($summaryData['age_groups'] as $ageGroup)
                    @php
                        $percentage = $summaryData['total_population'] > 0 ? round(($ageGroup['count'] / $summaryData['total_population']) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td>{{ $ageGroup['age_group'] }}</td>
                        <td>{{ number_format($ageGroup['count']) }}</td>
                        <td>{{ $percentage }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Gender Distribution -->
    @if(!empty($summaryData['gender']))
    <div class="section">
        <div class="section-title">Gender Distribution Analysis</div>
        <table class="breakdown-table">
            <thead>
                <tr>
                    <th>Gender</th>
                    <th>Count</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($summaryData['gender'] as $gender)
                    @php
                        $percentage = $summaryData['total_population'] > 0 ? round(($gender['count'] / $summaryData['total_population']) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td>{{ ucfirst($gender['gender']) }}</td>
                        <td>{{ number_format($gender['count']) }}</td>
                        <td>{{ $percentage }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Special Categories -->
    @if(!empty($summaryData['special_categories']))
    <div class="section">
        <div class="section-title">Special Categories</div>
        <table class="breakdown-table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Count</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach([
                    'fourps' => '4Ps Beneficiaries',
                    'senior_citizens' => 'Senior Citizens (60+)',
                    'pwd' => 'Persons with Disabilities',
                    'indigenous_people' => 'Indigenous People',
                    'registered_voters' => 'Registered Voters',
                    'resident_voters' => 'Resident Voters'
                ] as $key => $label)
                    @if(isset($summaryData['special_categories'][$key]) && $summaryData['special_categories'][$key] > 0)
                        @php
                            $count = $summaryData['special_categories'][$key];
                            $percentage = $summaryData['total_population'] > 0 ? round(($count / $summaryData['total_population']) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td>{{ $label }}</td>
                            <td>{{ number_format($count) }}</td>
                            <td>{{ $percentage }}%</td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Zone Distribution -->
    @if(!empty($summaryData['zones']))
    <div class="section">
        <div class="section-title">Top Zones by Population</div>
        <table class="breakdown-table">
            <thead>
                <tr>
                    <th>Zone</th>
                    <th>Population</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach(collect($summaryData['zones'])->sortByDesc('count')->take(10) as $zone)
                    @php
                        $percentage = $summaryData['total_population'] > 0 ? round(($zone['count'] / $summaryData['total_population']) * 100, 1) : 0;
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

    <!-- Top Occupations -->
    @if(!empty($summaryData['occupation']))
    <div class="section">
        <div class="section-title">Top Occupations</div>
        <table class="breakdown-table">
            <thead>
                <tr>
                    <th>Occupation</th>
                    <th>Count</th>
                </tr>
            </thead>
            <tbody>
                @foreach(collect($summaryData['occupation'])->take(15) as $occupation)
                    <tr>
                        <td>{{ $occupation['occupation'] }}</td>
                        <td>{{ number_format($occupation['count']) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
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
                    <div style="font-weight: bold; font-size: 11pt; margin-bottom: 2px;">Data Analytics Officer</div>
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