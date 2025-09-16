<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $reportData['title'] ?? 'Custom Report' }} - BMIS</title>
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
            font-size: 10pt;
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

        /* Report Metadata */
        .report-meta {
            display: table;
            width: 100%;
            margin-bottom: 25px;
            font-size: 9pt;
            border: 1px solid #ddd;
            page-break-inside: avoid;
        }

        .report-meta-row {
            display: table-row;
        }

        .report-meta-label {
            display: table-cell;
            background: #f8f9fa;
            padding: 6px 10px;
            font-weight: bold;
            border-bottom: 1px solid #ddd;
            width: 25%;
        }

        .report-meta-value {
            display: table-cell;
            padding: 6px 10px;
            border-bottom: 1px solid #ddd;
            border-left: 1px solid #ddd;
        }

        /* Data Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 8pt;
        }

        .data-table th {
            background: #0038A8 !important;
            color: white !important;
            font-weight: bold;
            padding: 8px 4px;
            text-align: center;
            border: 1px solid #002d7a;
            font-size: 8pt;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .data-table td {
            padding: 6px 4px;
            border: 1px solid #ddd;
            text-align: center;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .data-table tbody tr:nth-child(even) {
            background: #f8f9fa;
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

        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
            font-size: 12pt;
        }

        .section {
            margin: 20px 0;
            page-break-inside: avoid;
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
            
            .data-table {
                font-size: 7pt;
            }
            
            .data-table th,
            .data-table td {
                padding: 4px 2px;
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
                @if(isset($reportData['barangay_name']) && $reportData['barangay_name'])
                    Barangay {{ $reportData['barangay_name'] }}
                @else
                    Office of the City Mayor
                @endif
            </div>
            <div class="gov-department">Barangay Management Information System</div>
        </div>
    </div>

    <div class="report-title">{{ $reportData['title'] ?? 'Custom Data Report' }}</div>
    <div style="text-align: center; font-size: 12pt; color: #666; margin-bottom: 20px; font-style: italic;">
        User-Generated Analysis Report
    </div>

    <div class="security-line"></div>
        
    <!-- Report Metadata -->
    <div class="report-meta">
        <div class="report-meta-row">
            <div class="report-meta-label">Report Type</div>
            <div class="report-meta-value">Custom Data Analysis</div>
        </div>
        
        <div class="report-meta-row">
            <div class="report-meta-label">Geographic Scope</div>
            <div class="report-meta-value">{{ str_replace('Barangay: ', '', $reportData['scope'] ?? 'User-defined') }}</div>
        </div>
        
        <div class="report-meta-row">
            <div class="report-meta-label">Total Records</div>
            <div class="report-meta-value">{{ $reportData['data']->count() ?? 0 }}</div>
        </div>
        
        <div class="report-meta-row">
            <div class="report-meta-label">Generation Date</div>
            <div class="report-meta-value">{{ $reportData['generated_at']->format('F j, Y \a\t g:i A') ?? now()->format('F j, Y \a\t g:i A') }}</div>
        </div>
        
        <div class="report-meta-row">
            <div class="report-meta-label">Generated By</div>
            <div class="report-meta-value">{{ $reportData['generated_by'] ?? 'BMIS User' }}</div>
        </div>
        
        @if(isset($reportData['field_labels']) && !empty($reportData['field_labels']))
        <div class="report-meta-row">
            <div class="report-meta-label">Selected Fields</div>
            <div class="report-meta-value">{{ implode(', ', $reportData['field_labels']) }}</div>
        </div>
        @endif
    </div>

    <!-- Data Results Section -->
    <div class="section">
        @if($reportData['data'] && $reportData['data']->count() > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        @foreach($reportData['field_labels'] as $field => $label)
                            <th>{{ $label }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['data'] as $record)
                        <tr>
                            @foreach($reportData['field_labels'] as $field => $label)
                                <td>
                                    @php
                                        $value = data_get($record, $field) ?? 'N/A';
                                        
                                        // Format date fields
                                        if (in_array($field, ['birth_date', 'created_at', 'updated_at']) && $value && $value !== 'N/A') {
                                            $value = \Carbon\Carbon::parse($value)->format('M j, Y');
                                        }
                                        
                                        // Format numeric fields
                                        if (in_array($field, ['monthly_income', 'household_income']) && $value && $value !== 'N/A') {
                                            $value = '₱' . number_format($value, 2);
                                        }
                                    @endphp
                                    {{ $value }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-data">
                No records found matching the specified criteria.
            </div>
        @endif
    </div>

    <!-- Government Footer -->
    <div style="page-break-before: always;"></div>
    <div class="footer">
        <div style="border-top: 2px solid #0038A8; padding-top: 15px; margin-top: 40px;">
            <div style="font-weight: bold; color: #C41E3A; margin-bottom: 10px;">PUBLIC DOCUMENT</div>
            
            <!-- Generation Details -->
            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 8pt; margin-top: 20px; border-top: 1px solid #ddd; padding-top: 10px;">
                <div>
                    Generated by: {{ $reportData['generated_by'] ?? 'BMIS User' }}<br>
                    Date: {{ $reportData['generated_at']->format('F j, Y \a\t g:i A') ?? now()->format('F j, Y \a\t g:i A') }}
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
            
            <!-- Legal Notice -->
            <div style="margin-top: 20px; padding: 10px; border: 1px solid #ddd; background: #f8f9fa; font-size: 8pt;">
                <strong>Notice:</strong> This document contains information collected and maintained under 
                the authority of Republic Act No. 10173 (Data Privacy Act of 2012). Unauthorized disclosure, 
                copying, or distribution of this document is strictly prohibited.
            </div>
        </div>
    </div>
</body>
</html>