<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $report_title }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 15px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #1e40af;
        }
        
        .header h1 {
            color: #1e40af;
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        
        .header h2 {
            color: #dc2626;
            margin: 5px 0;
            font-size: 14px;
        }
        
        .header .subtitle {
            color: #666;
            font-size: 10px;
            margin: 5px 0;
        }
        
        .report-info {
            background-color: #f8fafc;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
        }
        
        .report-info table {
            width: 100%;
            font-size: 9px;
        }
        
        .report-info td {
            padding: 2px 5px;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 8px;
        }
        
        .data-table th {
            background-color: #1e40af;
            color: white;
            padding: 6px 4px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #1e40af;
        }
        
        .data-table td {
            padding: 4px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
        }
        
        .data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        
        .household-card {
            border: 2px solid #1e40af;
            margin-bottom: 20px;
            page-break-inside: avoid;
            background: white;
        }
        
        .household-header {
            background-color: #1e40af;
            color: white;
            padding: 8px;
            font-weight: bold;
            font-size: 11px;
        }
        
        .household-body {
            padding: 10px;
        }
        
        .household-info {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label {
            display: table-cell;
            width: 25%;
            font-weight: bold;
            padding: 2px 5px;
            color: #4b5563;
        }
        
        .info-value {
            display: table-cell;
            padding: 2px 5px;
        }
        
        .members-section {
            margin-top: 10px;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }
        
        .members-title {
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }
        
        .member-item {
            background-color: #f8fafc;
            padding: 4px 6px;
            margin-bottom: 3px;
            border-radius: 3px;
            font-size: 8px;
        }
        
        .member-name {
            font-weight: bold;
            color: #1f2937;
        }
        
        .member-details {
            color: #6b7280;
            margin-left: 10px;
        }
        
        .summary-stats {
            display: flex;
            justify-content: space-around;
            margin-bottom: 15px;
            background-color: #f0f9ff;
            padding: 10px;
            border-radius: 6px;
        }
        
        .stat-item {
            text-align: center;
            flex: 1;
        }
        
        .stat-number {
            font-size: 14px;
            font-weight: bold;
            color: #1e40af;
        }
        
        .stat-label {
            font-size: 8px;
            color: #666;
            margin-top: 2px;
        }
        
        .badge {
            display: inline-block;
            padding: 1px 4px;
            background-color: #dbeafe;
            color: #1d4ed8;
            border-radius: 8px;
            font-size: 7px;
            margin-right: 2px;
        }
        
        .badge.electricity {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .footer {
            position: fixed;
            bottom: 10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #666;
            border-top: 1px solid #e2e8f0;
            padding-top: 5px;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>REPUBLIC OF THE PHILIPPINES</h1>
        <h2>CITY OF MANILA</h2>
        <div class="subtitle">BARANGAY MANAGEMENT INFORMATION SYSTEM</div>
        <div style="margin-top: 10px; font-size: 14px; font-weight: bold; color: #1e40af;">
            {{ $report_title }}
        </div>
    </div>

    <!-- Report Information -->
    <div class="report-info">
        <table>
            <tr>
                <td><strong>Generated:</strong> {{ $generated_at->format('F d, Y g:i A') }}</td>
                <td><strong>Total Households:</strong> {{ number_format($total_count) }}</td>
                <td><strong>Report Type:</strong> Households Export</td>
            </tr>
        </table>
    </div>

    <!-- Summary Statistics -->
    <div class="summary-stats">
        <div class="stat-item">
            <div class="stat-number">{{ number_format($households->count()) }}</div>
            <div class="stat-label">Total Households</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ number_format($households->sum('members_count')) }}</div>
            <div class="stat-label">Total Members</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ number_format($households->where('has_electricity', true)->count()) }}</div>
            <div class="stat-label">With Electricity</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ number_format($households->avg('members_count'), 1) }}</div>
            <div class="stat-label">Avg. Household Size</div>
        </div>
    </div>

    <!-- Household Cards -->
    @foreach($households as $index => $household)
        <div class="household-card">
            <div class="household-header">
                HOUSEHOLD #{{ $household->household_number }} - {{ $household->barangay?->name ?? 'Unknown Barangay' }}
            </div>
            
            <div class="household-body">
                <div class="household-info">
                    <div class="info-row">
                        <div class="info-label">Household Head:</div>
                        <div class="info-value">{{ $household->head?->full_name ?? 'No Head Assigned' }}</div>
                        <div class="info-label">Zone:</div>
                        <div class="info-value">{{ $household->zone ?? 'N/A' }}</div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">Address:</div>
                        <div class="info-value">{{ $household->address ?? 'N/A' }}</div>
                        <div class="info-label">Type:</div>
                        <div class="info-value">{{ ucfirst($household->household_type ?? 'N/A') }}</div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">Structure:</div>
                        <div class="info-value">{{ ucfirst($household->structure_type ?? 'N/A') }}</div>
                        <div class="info-label">Members:</div>
                        <div class="info-value">{{ $household->members_count ?? 0 }}</div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">Monthly Income:</div>
                        <div class="info-value">₱{{ number_format($household->monthly_income ?? 0, 2) }}</div>
                        <div class="info-label">Income Source:</div>
                        <div class="info-value">{{ $household->income_source ?? 'N/A' }}</div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">Utilities:</div>
                        <div class="info-value">
                            @if($household->has_electricity)
                                <span class="badge electricity">Electricity</span>
                            @endif
                            <span class="badge">Water: {{ ucfirst($household->water_source ?? 'N/A') }}</span>
                            <span class="badge">Toilet: {{ ucfirst($household->toilet_type ?? 'N/A') }}</span>
                        </div>
                        <div class="info-label">Created:</div>
                        <div class="info-value">{{ $household->created_at->format('M d, Y') }}</div>
                    </div>
                </div>

                @if($household->members && $household->members->count() > 0)
                    <div class="members-section">
                        <div class="members-title">Household Members ({{ $household->members->count() }})</div>
                        @foreach($household->members as $member)
                            <div class="member-item">
                                <span class="member-name">{{ $member->full_name }}</span>
                                <span class="member-details">
                                    - {{ $member->pivot->relationship_to_head ?? 'Member' }}
                                    @if($member->age)
                                        | Age: {{ $member->age }}
                                    @endif
                                    @if($member->gender)
                                        | {{ ucfirst($member->gender) }}
                                    @endif
                                    @if($member->is_senior)
                                        | Senior Citizen
                                    @endif
                                    @if($member->is_pwd)
                                        | PWD
                                    @endif
                                    @if($member->is_4ps)
                                        | 4Ps
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        @if(($index + 1) % 2 == 0 && $index + 1 < $households->count())
            <div class="page-break"></div>
        @endif
    @endforeach

    <!-- Footer -->
    <div class="footer">
        <div>
            Generated by Barangay Management Information System (BMIS) | 
            {{ $generated_at->format('F d, Y g:i A') }} | 
            Page <script type="text/php">
                if (isset($pdf)) {
                    echo $pdf->get_canvas()->page_number() . " of " . $pdf->get_canvas()->page_count();
                }
            </script>
        </div>
        <div style="margin-top: 3px;">
            <strong>CONFIDENTIAL:</strong> This document contains personal information protected under RA 10173 (Data Privacy Act of 2012)
        </div>
    </div>
</body>
</html>
