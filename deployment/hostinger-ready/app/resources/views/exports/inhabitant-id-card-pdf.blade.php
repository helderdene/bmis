<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay ID Card - {{ $inhabitant->full_name }}</title>
    <style>
        @page {
            margin: 0;
            size: 85.60mm 53.98mm; /* ID-1 format */
        }
        
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            font-size: 7px;
            line-height: 1.2;
            color: #000;
            background: #fff;
        }
        
        .id-card {
            width: 85.60mm;
            height: 53.98mm;
            position: relative;
            border: 1px solid #000;
            box-sizing: border-box;
            overflow: hidden;
        }
        
        /* Front Side */
        .card-front {
            width: 100%;
            height: 100%;
            position: relative;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%);
            color: white;
        }
        
        .card-header {
            background: rgba(255, 255, 255, 0.15);
            padding: 2mm;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .header-title {
            font-size: 6px;
            font-weight: bold;
            margin: 0;
            line-height: 1.1;
        }
        
        .header-subtitle {
            font-size: 5px;
            margin: 0.5mm 0 0 0;
            opacity: 0.9;
        }
        
        .card-body {
            display: table;
            width: 100%;
            height: calc(100% - 12mm);
            padding: 1.5mm;
            box-sizing: border-box;
        }
        
        .photo-section {
            display: table-cell;
            width: 20mm;
            vertical-align: top;
            padding-right: 2mm;
        }
        
        .photo-container {
            width: 18mm;
            height: 22mm;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 2mm;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.1);
            position: relative;
        }
        
        .photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .photo-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.2);
            color: rgba(255, 255, 255, 0.7);
            font-size: 20px;
        }
        
        .info-section {
            display: table-cell;
            vertical-align: top;
            padding-left: 1mm;
        }
        
        .name-section {
            margin-bottom: 1.5mm;
        }
        
        .full-name {
            font-size: 8px;
            font-weight: bold;
            margin: 0;
            line-height: 1.1;
            text-shadow: 0 0 2px rgba(0, 0, 0, 0.3);
        }
        
        .card-number {
            font-size: 5px;
            margin: 0.5mm 0 0 0;
            opacity: 0.9;
            font-family: 'Courier New', monospace;
        }
        
        .details-grid {
            margin-top: 1mm;
        }
        
        .detail-row {
            margin-bottom: 0.8mm;
            font-size: 6px;
        }
        
        .detail-label {
            display: inline-block;
            width: 12mm;
            font-weight: bold;
            opacity: 0.9;
        }
        
        .detail-value {
            font-weight: normal;
        }
        
        .badges-section {
            position: absolute;
            top: 2mm;
            right: 2mm;
            width: 15mm;
        }
        
        .badge {
            display: block;
            font-size: 4px;
            padding: 0.5mm 1mm;
            margin-bottom: 0.5mm;
            border-radius: 1mm;
            text-align: center;
            font-weight: bold;
            line-height: 1;
        }
        
        .badge.senior {
            background: #fbbf24;
            color: #92400e;
        }
        
        .badge.pwd {
            background: #60a5fa;
            color: #1e3a8a;
        }
        
        .badge.fourps {
            background: #34d399;
            color: #065f46;
        }
        
        .badge.voter {
            background: #a78bfa;
            color: #4c1d95;
        }
        
        .qr-section {
            position: absolute;
            bottom: 1.5mm;
            right: 1.5mm;
            width: 12mm;
            height: 12mm;
        }
        
        .qr-code {
            width: 100%;
            height: 100%;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 1mm;
            background: white;
            padding: 0.5mm;
            box-sizing: border-box;
        }
        
        .qr-code img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .validity-section {
            position: absolute;
            bottom: 1.5mm;
            left: 2mm;
            font-size: 4px;
            opacity: 0.8;
        }
        
        .security-features {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .security-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.1) 1px, transparent 1px),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 3mm 3mm;
            opacity: 0.3;
        }
        
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 10px;
            color: rgba(255, 255, 255, 0.1);
            font-weight: bold;
            letter-spacing: 1px;
        }
        
        /* Back Side */
        .card-back {
            width: 100%;
            height: 100%;
            position: relative;
            background: #f8fafc;
            color: #1f2937;
            padding: 2mm;
            box-sizing: border-box;
            page-break-before: always;
        }
        
        .back-header {
            text-align: center;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 1mm;
            margin-bottom: 2mm;
        }
        
        .back-title {
            font-size: 7px;
            font-weight: bold;
            color: #1e40af;
            margin: 0;
        }
        
        .back-subtitle {
            font-size: 5px;
            color: #6b7280;
            margin: 0.5mm 0 0 0;
        }
        
        .back-content {
            font-size: 5px;
            line-height: 1.3;
        }
        
        .emergency-section {
            margin-bottom: 2mm;
        }
        
        .section-title {
            font-size: 6px;
            font-weight: bold;
            color: #374151;
            margin: 0 0 1mm 0;
            border-bottom: 1px solid #d1d5db;
            padding-bottom: 0.5mm;
        }
        
        .contact-info {
            margin-bottom: 1mm;
        }
        
        .signature-section {
            position: absolute;
            bottom: 5mm;
            left: 2mm;
            right: 2mm;
        }
        
        .signature-line {
            border-top: 1px solid #9ca3af;
            margin-top: 5mm;
            padding-top: 0.5mm;
            text-align: center;
            font-size: 5px;
            color: #6b7280;
        }
        
        .disclaimer {
            position: absolute;
            bottom: 1mm;
            left: 1mm;
            right: 1mm;
            font-size: 4px;
            color: #9ca3af;
            text-align: center;
            line-height: 1.2;
        }
        
        /* Print specific styles */
        @media print {
            .id-card {
                page-break-after: always;
            }
            
            .card-back {
                page-break-before: always;
            }
        }
    </style>
</head>
<body>
    <!-- Front Side -->
    <div class="id-card">
        <div class="card-front">
            <!-- Security Features -->
            <div class="security-features">
                <div class="security-pattern"></div>
                <div class="watermark">BMIS OFFICIAL</div>
            </div>
            
            <!-- Header -->
            <div class="card-header">
                <div class="header-title">REPUBLIC OF THE PHILIPPINES</div>
                <div class="header-title">CITY OF MANILA</div>
                <div class="header-subtitle">BARANGAY {{ strtoupper($inhabitant->barangay?->name ?? 'UNKNOWN') }}</div>
                <div class="header-subtitle">RESIDENT IDENTIFICATION CARD</div>
            </div>
            
            <!-- Badges -->
            <div class="badges-section">
                @if($cardData['is_senior'])
                    <div class="badge senior">SENIOR</div>
                @endif
                @if($cardData['is_pwd'])
                    <div class="badge pwd">PWD</div>
                @endif
                @if($cardData['is_4ps'])
                    <div class="badge fourps">4Ps</div>
                @endif
                @if($cardData['registered_voter'])
                    <div class="badge voter">VOTER</div>
                @endif
            </div>
            
            <!-- Main Content -->
            <div class="card-body">
                <!-- Photo Section -->
                <div class="photo-section">
                    <div class="photo-container">
                        @if($photo['has_photo'] && !$photo['placeholder'])
                            <img src="data:{{ $photo['mime_type'] }};base64,{{ $photo['content'] }}" alt="Photo" class="photo">
                        @else
                            <div class="photo-placeholder">
                                📷
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Information Section -->
                <div class="info-section">
                    <!-- Name -->
                    <div class="name-section">
                        <div class="full-name">{{ strtoupper($cardData['full_name']) }}</div>
                        <div class="card-number">{{ $cardData['card_number'] }}</div>
                    </div>
                    
                    <!-- Details -->
                    <div class="details-grid">
                        <div class="detail-row">
                            <span class="detail-label">Birth Date:</span>
                            <span class="detail-value">{{ $cardData['birth_date'] }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Age:</span>
                            <span class="detail-value">{{ $cardData['age'] }} years</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Gender:</span>
                            <span class="detail-value">{{ $cardData['gender'] }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Blood Type:</span>
                            <span class="detail-value">{{ $cardData['blood_type'] ?? 'N/A' }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Address:</span>
                            <span class="detail-value">{{ $cardData['zone'] ? 'Zone ' . $cardData['zone'] . ', ' : '' }}{{ $cardData['barangay'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- QR Code -->
            @if($qrCode['content'])
            <div class="qr-section">
                <div class="qr-code">
                    <img src="data:image/png;base64,{{ $qrCode['content'] }}" alt="QR Code">
                </div>
            </div>
            @endif
            
            <!-- Validity -->
            <div class="validity-section">
                <div>Valid Until: {{ $cardData['valid_until'] }}</div>
                <div>Security: {{ $cardData['security_code'] }}</div>
            </div>
        </div>
    </div>
    
    <!-- Back Side -->
    <div class="id-card">
        <div class="card-back">
            <!-- Header -->
            <div class="back-header">
                <div class="back-title">BARANGAY MANAGEMENT INFORMATION SYSTEM</div>
                <div class="back-subtitle">Resident Identification Card</div>
            </div>
            
            <!-- Content -->
            <div class="back-content">
                <!-- Personal Information -->
                <div class="section-title">PERSONAL INFORMATION</div>
                <div class="contact-info">
                    <strong>Full Name:</strong> {{ $cardData['full_name'] }}<br>
                    <strong>Civil Status:</strong> {{ $cardData['civil_status'] }}<br>
                    @if($cardData['mobile'])
                        <strong>Mobile:</strong> {{ $cardData['mobile'] }}<br>
                    @endif
                    @if($cardData['email'])
                        <strong>Email:</strong> {{ $cardData['email'] }}<br>
                    @endif
                    <strong>Address:</strong> {{ $cardData['address'] }}
                    @if($cardData['zone'])
                        , Zone {{ $cardData['zone'] }}
                    @endif
                    , {{ $cardData['barangay'] }}, {{ $cardData['city'] }}
                </div>
                
                <!-- Emergency Contact -->
                @if(isset($cardData['emergency_contact']))
                <div class="emergency-section">
                    <div class="section-title">EMERGENCY CONTACT</div>
                    <div class="contact-info">
                        <strong>Name:</strong> {{ $cardData['emergency_contact']['name'] }}<br>
                        <strong>Relationship:</strong> {{ $cardData['emergency_contact']['relationship'] }}<br>
                        <strong>Phone:</strong> {{ $cardData['emergency_contact']['phone'] }}
                    </div>
                </div>
                @endif
                
                <!-- Important Notes -->
                <div class="section-title">IMPORTANT NOTES</div>
                <div style="font-size: 4px; line-height: 1.2;">
                    • This card is property of the Barangay and must be returned upon request.<br>
                    • Report loss or theft immediately to the Barangay Office.<br>
                    • This card serves as proof of residency within the barangay.<br>
                    • Card is valid for three (3) years from issue date.<br>
                    • Misuse or falsification is punishable by law.
                </div>
                
                <!-- Card Information -->
                <div style="margin-top: 2mm; font-size: 4px;">
                    <strong>Issue Date:</strong> {{ $cardData['issue_date'] }}<br>
                    <strong>Valid Until:</strong> {{ $cardData['valid_until'] }}<br>
                    <strong>Issued By:</strong> {{ $cardData['issued_by'] }}<br>
                    <strong>Card Version:</strong> {{ $cardData['card_version'] }}
                </div>
            </div>
            
            <!-- Signature Section -->
            <div class="signature-section">
                <div style="display: table; width: 100%;">
                    <div style="display: table-cell; width: 50%; text-align: center;">
                        <div class="signature-line">Cardholder Signature</div>
                    </div>
                    <div style="display: table-cell; width: 50%; text-align: center;">
                        <div class="signature-line">{{ $cardData['barangay_official'] }}</div>
                        <div style="font-size: 4px; margin-top: 0.5mm;">Barangay Captain</div>
                    </div>
                </div>
            </div>
            
            <!-- Disclaimer -->
            <div class="disclaimer">
                This card contains personal information protected under RA 10173 (Data Privacy Act of 2012)
            </div>
        </div>
    </div>
</body>
</html>
