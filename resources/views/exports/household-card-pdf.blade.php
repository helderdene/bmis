<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Household Card - {{ $household->household_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #1e40af;
        }
        
        .header h1 {
            color: #1e40af;
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }
        
        .header h2 {
            color: #dc2626;
            margin: 5px 0;
            font-size: 16px;
        }
        
        .header .subtitle {
            color: #666;
            font-size: 12px;
            margin: 5px 0;
        }
        
        .card-title {
            background-color: #1e40af;
            color: white;
            padding: 12px;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            border-radius: 6px;
        }
        
        .household-header {
            background-color: #f8fafc;
            border: 2px solid #e2e8f0;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
        }
        
        .household-number {
            font-size: 24px;
            font-weight: bold;
            color: #1e40af;
            text-align: center;
            margin-bottom: 10px;
        }
        
        .basic-info {
            display: table;
            width: 100%;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label {
            display: table-cell;
            width: 25%;
            font-weight: bold;
            padding: 5px 10px 5px 0;
            color: #4b5563;
            vertical-align: top;
        }
        
        .info-value {
            display: table-cell;
            padding: 5px 0;
            vertical-align: top;
        }
        
        .info-section {
            margin-bottom: 20px;
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
        }
        
        .section-header {
            background-color: #374151;
            color: white;
            padding: 8px 12px;
            font-weight: bold;
            font-size: 12px;
            border-radius: 6px 6px 0 0;
        }
        
        .section-content {
            padding: 12px;
        }
        
        .members-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }
        
        .member-header {
            display: table-row;
            background-color: #e5e7eb;
            font-weight: bold;
        }
        
        .member-row {
            display: table-row;
        }
        
        .member-row:nth-child(even) {
            background-color: #f8fafc;
        }
        
        .member-cell {
            display: table-cell;
            padding: 6px 8px;
            border: 1px solid #d1d5db;
            vertical-align: top;
            font-size: 10px;
        }
        
        .member-cell.header {
            background-color: #e5e7eb;
            font-weight: bold;
            text-align: center;
        }
        
        .member-name {
            font-weight: bold;
            color: #1f2937;
        }
        
        .head-indicator {
            background-color: #fef3c7;
            color: #92400e;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 8px;
            font-weight: bold;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 6px;
            margin-right: 3px;
            margin-bottom: 2px;
            border-radius: 10px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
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
        
        .badge.voter {
            background-color: #dbeafe;
            color: #1d4ed8;
        }
        
        .utilities-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 10px;
        }
        
        .utility-item {
            background-color: #f3f4f6;
            padding: 8px;
            border-radius: 4px;
            text-align: center;
            font-size: 10px;
        }
        
        .utility-icon {
            font-size: 16px;
            margin-bottom: 4px;
        }
        
        .utility-status {
            font-weight: bold;
        }
        
        .utility-available {
            color: #059669;
        }
        
        .utility-unavailable {
            color: #dc2626;
        }
        
        .statistics {
            background-color: #f0f9ff;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            text-align: center;
        }
        
        .stat-item {
            background-color: white;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #e2e8f0;
        }
        
        .stat-number {
            font-size: 16px;
            font-weight: bold;
            color: #1e40af;
        }
        
        .stat-label {
            font-size: 9px;
            color: #666;
            margin-top: 2px;
        }
        
        .footer {
            position: fixed;
            bottom: 15px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #666;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }
        
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 48px;
            color: rgba(30, 64, 175, 0.1);
            font-weight: bold;
            z-index: -1;
        }
    </style>
</head>
<body>
    <!-- Watermark -->
    <div class="watermark">BMIS OFFICIAL</div>

    <!-- Header -->
    <div class="header">
        <h1>REPUBLIC OF THE PHILIPPINES</h1>
        <h2>CITY OF MANILA</h2>
        <div class="subtitle">BARANGAY MANAGEMENT INFORMATION SYSTEM</div>
    </div>

    <!-- Card Title -->
    <div class="card-title">
        OFFICIAL HOUSEHOLD CARD
    </div>

    <!-- Household Header -->
    <div class="household-header">
        <div class="household-number">{{ $household->household_number }}</div>
        <div class="basic-info">
            <div class="info-row">
                <div class="info-label">Barangay:</div>
                <div class="info-value">{{ $household->barangay?->name ?? 'Not Assigned' }}</div>
                <div class="info-label">Zone:</div>
                <div class="info-value">{{ $household->zone ?? 'Not Specified' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Address:</div>
                <div class="info-value" style="width: 75%;">{{ $household->address ?? 'Not Specified' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Generated:</div>
                <div class="info-value">{{ $generated_at->format('F d, Y g:i A') }}</div>
                <div class="info-label">Card ID:</div>
                <div class="info-value">{{ $household->id }}-{{ $generated_at->format('Ymd') }}</div>
            </div>
        </div>
    </div>

    <!-- Household Statistics -->
    <div class="statistics">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">{{ $household->members->count() }}</div>
                <div class="stat-label">Total Members</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $household->members->where('pivot.relationship_to_head', 'head')->count() + $household->members->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= 18')->count() }}</div>
                <div class="stat-label">Adults</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $household->members->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) < 18')->count() }}</div>
                <div class="stat-label">Children</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $household->members->where('is_senior', true)->count() }}</div>
                <div class="stat-label">Senior Citizens</div>
            </div>
        </div>
    </div>

    <!-- Household Information -->
    <div class="info-section">
        <div class="section-header">HOUSEHOLD INFORMATION</div>
        <div class="section-content">
            <div class="basic-info">
                <div class="info-row">
                    <div class="info-label">Household Head:</div>
                    <div class="info-value">{{ $household->head?->full_name ?? 'No Head Assigned' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Household Type:</div>
                    <div class="info-value">{{ ucfirst($household->household_type ?? 'Not Specified') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Structure Type:</div>
                    <div class="info-value">{{ ucfirst($household->structure_type ?? 'Not Specified') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Monthly Income:</div>
                    <div class="info-value">₱{{ number_format($household->monthly_income ?? 0, 2) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Income Source:</div>
                    <div class="info-value">{{ $household->income_source ?? 'Not Specified' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Established:</div>
                    <div class="info-value">{{ $household->created_at->format('F d, Y') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Utilities & Facilities -->
    <div class="info-section">
        <div class="section-header">UTILITIES & FACILITIES</div>
        <div class="section-content">
            <div class="utilities-grid">
                <div class="utility-item">
                    <div class="utility-icon">⚡</div>
                    <div class="utility-status {{ $household->has_electricity ? 'utility-available' : 'utility-unavailable' }}">
                        {{ $household->has_electricity ? 'Electricity Available' : 'No Electricity' }}
                    </div>
                </div>
                <div class="utility-item">
                    <div class="utility-icon">💧</div>
                    <div class="utility-status">
                        Water: {{ ucfirst($household->water_source ?? 'Not Specified') }}
                    </div>
                </div>
                <div class="utility-item">
                    <div class="utility-icon">🚽</div>
                    <div class="utility-status">
                        Toilet: {{ ucfirst($household->toilet_type ?? 'Not Specified') }}
                    </div>
                </div>
                <div class="utility-item">
                    <div class="utility-icon">🏠</div>
                    <div class="utility-status">
                        {{ ucfirst($household->structure_type ?? 'Not Specified') }} Structure
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Household Members -->
    @if($household->members && $household->members->count() > 0)
    <div class="info-section">
        <div class="section-header">HOUSEHOLD MEMBERS ({{ $household->members->count() }})</div>
        <div class="section-content">
            <div class="members-grid">
                <div class="member-header">
                    <div class="member-cell header" style="width: 25%;">Name</div>
                    <div class="member-cell header" style="width: 15%;">Relationship</div>
                    <div class="member-cell header" style="width: 10%;">Age</div>
                    <div class="member-cell header" style="width: 10%;">Gender</div>
                    <div class="member-cell header" style="width: 15%;">Civil Status</div>
                    <div class="member-cell header" style="width: 25%;">Special Categories</div>
                </div>

                @foreach($household->members as $member)
                    <div class="member-row">
                        <div class="member-cell">
                            <div class="member-name">{{ $member->full_name }}</div>
                            @if($member->pivot->relationship_to_head === 'head')
                                <div class="head-indicator">HOUSEHOLD HEAD</div>
                            @endif
                        </div>
                        <div class="member-cell">
                            {{ ucfirst($member->pivot->relationship_to_head ?? 'Member') }}
                        </div>
                        <div class="member-cell">
                            {{ $member->age ?? 'N/A' }}
                        </div>
                        <div class="member-cell">
                            {{ ucfirst($member->gender) }}
                        </div>
                        <div class="member-cell">
                            {{ ucfirst($member->civil_status ?? 'N/A') }}
                        </div>
                        <div class="member-cell">
                            @if($member->is_senior)
                                <span class="badge senior">Senior</span>
                            @endif
                            @if($member->is_pwd)
                                <span class="badge pwd">PWD</span>
                            @endif
                            @if($member->is_4ps)
                                <span class="badge fourps">4Ps</span>
                            @endif
                            @if($member->registered_voter)
                                <span class="badge voter">Voter</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Additional Information -->
    @if($household->notes)
    <div class="info-section">
        <div class="section-header">ADDITIONAL NOTES</div>
        <div class="section-content">
            {{ $household->notes }}
        </div>
    </div>
    @endif

    <!-- System Information -->
    <div class="info-section">
        <div class="section-header">SYSTEM INFORMATION</div>
        <div class="section-content">
            <div class="basic-info">
                <div class="info-row">
                    <div class="info-label">Record Created:</div>
                    <div class="info-value">{{ $household->created_at->format('F d, Y g:i A') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Last Updated:</div>
                    <div class="info-value">{{ $household->updated_at->format('F d, Y g:i A') }}</div>
                </div>
                @if($household->created_by)
                <div class="info-row">
                    <div class="info-label">Created By:</div>
                    <div class="info-value">{{ $household->creator?->name ?? 'System' }}</div>
                </div>
                @endif
                <div class="info-row">
                    <div class="info-label">Record Status:</div>
                    <div class="info-value">Active</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div>
            <strong>OFFICIAL DOCUMENT</strong> - Generated by Barangay Management Information System (BMIS)<br>
            {{ $generated_at->format('F d, Y g:i A') }} | Card ID: {{ $household->id }}-{{ $generated_at->format('Ymd-His') }}
        </div>
        <div style="margin-top: 5px;">
            <strong>CONFIDENTIAL:</strong> This document contains personal information protected under RA 10173 (Data Privacy Act of 2012)
        </div>
    </div>
</body>
</html>
