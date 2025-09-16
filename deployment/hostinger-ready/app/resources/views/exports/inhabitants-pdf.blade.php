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
        
        .filters {
            background-color: #fef3c7;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #f59e0b;
            border-radius: 4px;
            font-size: 9px;
        }
        
        .filters strong {
            color: #92400e;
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
        
        .data-table tr:hover {
            background-color: #e0f2fe;
        }
        
        .status {
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status.active {
            background-color: #dcfce7;
            color: #166534;
        }
        
        .status.inactive {
            background-color: #f1f5f9;
            color: #475569;
        }
        
        .status.deceased {
            background-color: #fee2e2;
            color: #dc2626;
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
        
        .badge.senior {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .badge.pwd {
            background-color: #e0f2fe;
            color: #0369a1;
        }
        
        .badge.fourps {
            background-color: #dcfce7;
            color: #166534;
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
                <td><strong>Total Records:</strong> {{ number_format($total_count) }}</td>
                <td><strong>Report Type:</strong> Inhabitants Export</td>
            </tr>
        </table>
    </div>

    <!-- Active Filters -->
    @if(!empty(array_filter($filters)))
    <div class="filters">
        <strong>Applied Filters:</strong>
        @if(isset($filters['barangay_id']))
            Barangay: {{ App\Models\Barangay::find($filters['barangay_id'])->name ?? 'Unknown' }} •
        @endif
        @if(isset($filters['status']))
            Status: {{ ucfirst($filters['status']) }} •
        @endif
        @if(isset($filters['gender']))
            Gender: {{ ucfirst($filters['gender']) }} •
        @endif
        @if(isset($filters['zone']))
            Zone: {{ $filters['zone'] }} •
        @endif
        @if(isset($filters['age_min']) || isset($filters['age_max']))
            Age Range: {{ $filters['age_min'] ?? 'Any' }} - {{ $filters['age_max'] ?? 'Any' }} •
        @endif
        @if(isset($filters['senior']) && $filters['senior'])
            Senior Citizens Only •
        @endif
        @if(isset($filters['4ps']) && $filters['4ps'])
            4Ps Beneficiaries Only •
        @endif
        @if(isset($filters['pwd']) && $filters['pwd'])
            PWD Only •
        @endif
        @if(isset($filters['search']))
            Search: "{{ $filters['search'] }}" •
        @endif
    </div>
    @endif

    <!-- Summary Statistics -->
    <div class="summary-stats">
        <div class="stat-item">
            <div class="stat-number">{{ number_format($inhabitants->count()) }}</div>
            <div class="stat-label">Total Inhabitants</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ number_format($inhabitants->where('gender', 'male')->count()) }}</div>
            <div class="stat-label">Male</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ number_format($inhabitants->where('gender', 'female')->count()) }}</div>
            <div class="stat-label">Female</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ number_format($inhabitants->where('is_senior', true)->count()) }}</div>
            <div class="stat-label">Senior Citizens</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ number_format($inhabitants->where('is_pwd', true)->count()) }}</div>
            <div class="stat-label">PWD</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ number_format($inhabitants->where('is_4ps', true)->count()) }}</div>
            <div class="stat-label">4Ps Beneficiaries</div>
        </div>
    </div>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 20%;">Full Name</th>
                <th style="width: 8%;">Age</th>
                <th style="width: 6%;">Gender</th>
                <th style="width: 10%;">Civil Status</th>
                <th style="width: 15%;">Address</th>
                <th style="width: 5%;">Zone</th>
                <th style="width: 12%;">Contact</th>
                <th style="width: 8%;">Status</th>
                <th style="width: 11%;">Special Categories</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inhabitants as $index => $inhabitant)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $inhabitant->full_name }}</strong>
                        @if($inhabitant->suffix)
                            <br><small>{{ $inhabitant->suffix }}</small>
                        @endif
                    </td>
                    <td>{{ $inhabitant->age ?? 'N/A' }}</td>
                    <td>{{ ucfirst($inhabitant->gender) }}</td>
                    <td>{{ ucfirst($inhabitant->civil_status ?? 'N/A') }}</td>
                    <td>{{ $inhabitant->address ?? 'N/A' }}</td>
                    <td>{{ $inhabitant->zone ?? 'N/A' }}</td>
                    <td>
                        @if($inhabitant->mobile)
                            {{ $inhabitant->formatted_mobile }}<br>
                        @endif
                        @if($inhabitant->email)
                            <small>{{ $inhabitant->email }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="status {{ $inhabitant->status }}">
                            {{ ucfirst($inhabitant->status) }}
                        </span>
                    </td>
                    <td>
                        @if($inhabitant->is_senior)
                            <span class="badge senior">Senior</span>
                        @endif
                        @if($inhabitant->is_pwd)
                            <span class="badge pwd">PWD</span>
                        @endif
                        @if($inhabitant->is_4ps)
                            <span class="badge fourps">4Ps</span>
                        @endif
                        @if($inhabitant->registered_voter)
                            <span class="badge">Voter</span>
                        @endif
                    </td>
                </tr>
                
                @if(($index + 1) % 25 == 0 && $index + 1 < $inhabitants->count())
                    </tbody>
                    </table>
                    <div class="page-break"></div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th style="width: 20%;">Full Name</th>
                                <th style="width: 8%;">Age</th>
                                <th style="width: 6%;">Gender</th>
                                <th style="width: 10%;">Civil Status</th>
                                <th style="width: 15%;">Address</th>
                                <th style="width: 5%;">Zone</th>
                                <th style="width: 12%;">Contact</th>
                                <th style="width: 8%;">Status</th>
                                <th style="width: 11%;">Special Categories</th>
                            </tr>
                        </thead>
                        <tbody>
                @endif
            @endforeach
        </tbody>
    </table>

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
