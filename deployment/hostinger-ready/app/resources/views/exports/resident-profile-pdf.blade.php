<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resident Profile - {{ $inhabitant->full_name }}</title>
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
        
        .profile-title {
            background-color: #1e40af;
            color: white;
            padding: 10px;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        
        .profile-header {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            background-color: #f8fafc;
            border: 2px solid #e2e8f0;
            padding: 15px;
        }
        
        .profile-photo {
            display: table-cell;
            width: 120px;
            vertical-align: top;
            text-align: center;
            padding-right: 20px;
        }
        
        .photo-placeholder {
            width: 100px;
            height: 120px;
            border: 2px solid #d1d5db;
            background-color: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            font-size: 10px;
            margin-bottom: 10px;
        }
        
        .qr-code {
            width: 80px;
            height: 80px;
            border: 1px solid #d1d5db;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            font-size: 9px;
            margin: 0 auto;
        }
        
        .profile-basic {
            display: table-cell;
            vertical-align: top;
        }
        
        .basic-info {
            margin-bottom: 15px;
        }
        
        .name-section {
            font-size: 18px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }
        
        .id-section {
            font-size: 12px;
            color: #666;
            margin-bottom: 10px;
        }
        
        .status-badges {
            margin-top: 10px;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            margin-right: 5px;
            margin-bottom: 3px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .badge.active {
            background-color: #dcfce7;
            color: #166534;
        }
        
        .badge.inactive {
            background-color: #f1f5f9;
            color: #475569;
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
        
        .info-grid {
            display: table;
            width: 100%;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label {
            display: table-cell;
            width: 30%;
            font-weight: bold;
            padding: 4px 8px 4px 0;
            color: #4b5563;
            vertical-align: top;
        }
        
        .info-value {
            display: table-cell;
            padding: 4px 0;
            vertical-align: top;
        }
        
        .households-list {
            margin-top: 10px;
        }
        
        .household-item {
            background-color: #f3f4f6;
            padding: 8px;
            margin-bottom: 5px;
            border-radius: 4px;
            font-size: 10px;
        }
        
        .household-number {
            font-weight: bold;
            color: #1e40af;
        }
        
        .programs-list {
            margin-top: 10px;
        }
        
        .program-item {
            background-color: #f0f9ff;
            padding: 8px;
            margin-bottom: 5px;
            border-radius: 4px;
            border-left: 3px solid #3b82f6;
            font-size: 10px;
        }
        
        .program-name {
            font-weight: bold;
            color: #1e40af;
        }
        
        .program-status {
            font-size: 9px;
            color: #666;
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

    <!-- Profile Title -->
    <div class="profile-title">
        OFFICIAL RESIDENT PROFILE
    </div>

    <!-- Profile Header with Photo and Basic Info -->
    <div class="profile-header">
        <div class="profile-photo">
            <div class="photo-placeholder">
                @if($inhabitant->photo_path)
                    PHOTO
                @else
                    NO PHOTO
                @endif
            </div>
            <div class="qr-code">
                QR CODE<br>{{ $qr_code }}
            </div>
        </div>
        
        <div class="profile-basic">
            <div class="basic-info">
                <div class="name-section">{{ $inhabitant->full_name }}</div>
                <div class="id-section">
                    <strong>Resident ID:</strong> {{ $inhabitant->id }}<br>
                    <strong>Barangay:</strong> {{ $inhabitant->barangay?->name ?? 'Not Assigned' }}<br>
                    <strong>Generated:</strong> {{ $generated_at->format('F d, Y g:i A') }}
                </div>
                
                <div class="status-badges">
                    <span class="badge {{ $inhabitant->status }}">{{ ucfirst($inhabitant->status) }}</span>
                    @if($inhabitant->is_senior)
                        <span class="badge senior">Senior Citizen</span>
                    @endif
                    @if($inhabitant->is_pwd)
                        <span class="badge pwd">Person with Disability</span>
                    @endif
                    @if($inhabitant->is_4ps)
                        <span class="badge fourps">4Ps Beneficiary</span>
                    @endif
                    @if($inhabitant->registered_voter)
                        <span class="badge voter">Registered Voter</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Personal Information -->
    <div class="info-section">
        <div class="section-header">PERSONAL INFORMATION</div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Full Name:</div>
                    <div class="info-value">{{ $inhabitant->full_name }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Birth Date:</div>
                    <div class="info-value">{{ $inhabitant->birth_date?->format('F d, Y') ?? 'Not Specified' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Age:</div>
                    <div class="info-value">{{ $inhabitant->age ?? 'Not Calculated' }} years old</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Gender:</div>
                    <div class="info-value">{{ ucfirst($inhabitant->gender) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Civil Status:</div>
                    <div class="info-value">{{ ucfirst($inhabitant->civil_status ?? 'Not Specified') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Citizenship:</div>
                    <div class="info-value">{{ $inhabitant->citizenship ?? 'Filipino' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Religion:</div>
                    <div class="info-value">{{ $inhabitant->religion ?? 'Not Specified' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Ethnicity:</div>
                    <div class="info-value">{{ $inhabitant->ethnicity ?? 'Not Specified' }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Physical Information -->
    <div class="info-section">
        <div class="section-header">PHYSICAL INFORMATION</div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Height:</div>
                    <div class="info-value">{{ $inhabitant->height ? $inhabitant->height . ' cm' : 'Not Specified' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Weight:</div>
                    <div class="info-value">{{ $inhabitant->weight ? $inhabitant->weight . ' kg' : 'Not Specified' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Blood Type:</div>
                    <div class="info-value">{{ $inhabitant->blood_type ?? 'Not Specified' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Complexion:</div>
                    <div class="info-value">{{ ucfirst($inhabitant->complexion ?? 'Not Specified') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact & Address Information -->
    <div class="info-section">
        <div class="section-header">CONTACT & ADDRESS INFORMATION</div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Address:</div>
                    <div class="info-value">{{ $inhabitant->address ?? 'Not Specified' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Zone/Purok:</div>
                    <div class="info-value">{{ $inhabitant->zone ?? 'Not Specified' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Mobile Number:</div>
                    <div class="info-value">{{ $inhabitant->formatted_mobile ?? 'Not Specified' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email Address:</div>
                    <div class="info-value">{{ $inhabitant->email ?? 'Not Specified' }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Education & Occupation -->
    <div class="info-section">
        <div class="section-header">EDUCATION & OCCUPATION</div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Educational Attainment:</div>
                    <div class="info-value">{{ $inhabitant->education ?? 'Not Specified' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Occupation:</div>
                    <div class="info-value">{{ $inhabitant->occupation ?? 'Not Specified' }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Identification Information -->
    <div class="info-section">
        <div class="section-header">IDENTIFICATION INFORMATION</div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">ID Type:</div>
                    <div class="info-value">{{ $inhabitant->id_type ?? 'Not Specified' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">ID Number:</div>
                    <div class="info-value">{{ $inhabitant->id_number ?? 'Not Specified' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Voter Status:</div>
                    <div class="info-value">
                        @if($inhabitant->registered_voter)
                            Registered Voter
                            @if($inhabitant->resident_voter)
                                (Votes in this Barangay)
                            @else
                                (Votes elsewhere)
                            @endif
                        @else
                            Not Registered
                        @endif
                    </div>
                </div>
                @if($inhabitant->last_voted_year)
                <div class="info-row">
                    <div class="info-label">Last Voted:</div>
                    <div class="info-value">{{ $inhabitant->last_voted_year }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Special Categories -->
    @if($inhabitant->is_pwd || $inhabitant->is_ip)
    <div class="info-section">
        <div class="section-header">SPECIAL CATEGORIES</div>
        <div class="section-content">
            <div class="info-grid">
                @if($inhabitant->is_pwd)
                <div class="info-row">
                    <div class="info-label">PWD Status:</div>
                    <div class="info-value">Person with Disability</div>
                </div>
                @if($inhabitant->pwd_type)
                <div class="info-row">
                    <div class="info-label">Disability Type:</div>
                    <div class="info-value">{{ $inhabitant->pwd_type }}</div>
                </div>
                @endif
                @endif
                
                @if($inhabitant->is_ip)
                <div class="info-row">
                    <div class="info-label">Indigenous People:</div>
                    <div class="info-value">{{ $inhabitant->ip_tribe ?? 'Member of Indigenous Community' }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Household Information -->
    @if($inhabitant->households && $inhabitant->households->count() > 0)
    <div class="info-section">
        <div class="section-header">HOUSEHOLD INFORMATION</div>
        <div class="section-content">
            <div class="households-list">
                @foreach($inhabitant->households as $household)
                    <div class="household-item">
                        <span class="household-number">Household #{{ $household->household_number }}</span><br>
                        <strong>Relationship:</strong> {{ $household->pivot->relationship_to_head ?? 'Member' }}<br>
                        @if($household->pivot->is_primary_residence)
                            <strong>Primary Residence</strong><br>
                        @endif
                        <strong>Address:</strong> {{ $household->address ?? 'Not Specified' }}
                        @if($household->zone)
                            , Zone {{ $household->zone }}
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Program Beneficiaries -->
    @if($inhabitant->programBeneficiaries && $inhabitant->programBeneficiaries->count() > 0)
    <div class="info-section">
        <div class="section-header">GOVERNMENT PROGRAMS</div>
        <div class="section-content">
            <div class="programs-list">
                @foreach($inhabitant->programBeneficiaries as $beneficiary)
                    <div class="program-item">
                        <div class="program-name">{{ $beneficiary->program?->name ?? 'Unknown Program' }}</div>
                        <div class="program-status">
                            Status: {{ ucfirst($beneficiary->status) }} | 
                            Registered: {{ $beneficiary->registered_date?->format('M d, Y') ?? 'Not specified' }}
                            @if($beneficiary->approved_date)
                                | Approved: {{ $beneficiary->approved_date->format('M d, Y') }}
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- System Information -->
    <div class="info-section">
        <div class="section-header">SYSTEM INFORMATION</div>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Registration Date:</div>
                    <div class="info-value">{{ $inhabitant->registered_at?->format('F d, Y g:i A') ?? $inhabitant->created_at->format('F d, Y g:i A') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Last Updated:</div>
                    <div class="info-value">{{ $inhabitant->updated_at->format('F d, Y g:i A') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Record Status:</div>
                    <div class="info-value">{{ ucfirst($inhabitant->status) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div>
            <strong>OFFICIAL DOCUMENT</strong> - Generated by Barangay Management Information System (BMIS)<br>
            {{ $generated_at->format('F d, Y g:i A') }} | Document ID: {{ $inhabitant->id }}-{{ $generated_at->format('Ymd-His') }}
        </div>
        <div style="margin-top: 5px;">
            <strong>CONFIDENTIAL:</strong> This document contains personal information protected under RA 10173 (Data Privacy Act of 2012)
        </div>
    </div>
</body>
</html>
