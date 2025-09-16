<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Batch ID Cards - {{ $total_cards }} Cards</title>
    <style>
        @page {
            margin: 10mm;
            size: A4 portrait;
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
        
        .batch-header {
            text-align: center;
            margin-bottom: 10mm;
            padding: 5mm;
            border: 2px solid #1e40af;
            background: #f0f9ff;
        }
        
        .batch-title {
            font-size: 16px;
            font-weight: bold;
            color: #1e40af;
            margin: 0;
        }
        
        .batch-subtitle {
            font-size: 12px;
            color: #374151;
            margin: 2mm 0 0 0;
        }
        
        .batch-info {
            font-size: 10px;
            color: #6b7280;
            margin: 2mm 0 0 0;
        }
        
        .cards-grid {
            display: table;
            width: 100%;
            table-layout: fixed;
        }
        
        .cards-row {
            display: table-row;
            page-break-inside: avoid;
        }
        
        .card-cell {
            display: table-cell;
            width: 50%;
            padding: 5mm;
            vertical-align: top;
            box-sizing: border-box;
        }
        
        .id-card {
            width: 85.60mm;
            height: 53.98mm;
            position: relative;
            border: 1px solid #000;
            box-sizing: border-box;
            overflow: hidden;
            margin: 0 auto;
            page-break-inside: avoid;
        }
        
        /* Card Styles - Same as single card template */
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
        
        .page-footer {
            position: fixed;
            bottom: 5mm;
            left: 10mm;
            right: 10mm;
            text-align: center;
            font-size: 8px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 2mm;
        }
        
        .cutting-guides {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 10;
        }
        
        .cutting-guide {
            position: absolute;
            background: #9ca3af;
        }
        
        .cutting-guide.horizontal {
            height: 0.5mm;
            width: 10mm;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .cutting-guide.vertical {
            width: 0.5mm;
            height: 10mm;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .cutting-guide.top {
            top: -2.5mm;
        }
        
        .cutting-guide.bottom {
            bottom: -2.5mm;
        }
        
        .cutting-guide.left {
            left: -2.5mm;
        }
        
        .cutting-guide.right {
            right: -2.5mm;
        }
        
        /* Print specific styles */
        @media print {
            .cards-row {
                page-break-inside: avoid;
            }
            
            .batch-header {
                page-break-after: avoid;
            }
        }
        
        /* Card numbering */
        .card-index {
            position: absolute;
            top: -5mm;
            left: 2mm;
            font-size: 8px;
            color: #6b7280;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Batch Header -->
    <div class="batch-header">
        <div class="batch-title">BARANGAY RESIDENT ID CARDS</div>
        <div class="batch-subtitle">Batch Printing Document</div>
        <div class="batch-info">
            Total Cards: {{ $total_cards }} | Generated: {{ $generated_at->format('F d, Y g:i A') }}
        </div>
    </div>
    
    <!-- Cards Grid -->
    <div class="cards-grid">
        @foreach(array_chunk($cards, 2) as $cardPair)
            <div class="cards-row">
                @foreach($cardPair as $index => $card)
                    <div class="card-cell">
                        <!-- Cutting Guides -->
                        <div class="cutting-guides">
                            <div class="cutting-guide horizontal top"></div>
                            <div class="cutting-guide horizontal bottom"></div>
                            <div class="cutting-guide vertical left"></div>
                            <div class="cutting-guide vertical right"></div>
                        </div>
                        
                        <!-- Card Index -->
                        <div class="card-index">Card {{ $loop->parent->index * 2 + $loop->index + 1 }}</div>
                        
                        <!-- ID Card -->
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
                                    <div class="header-subtitle">BARANGAY {{ strtoupper($card['inhabitant']->barangay?->name ?? 'UNKNOWN') }}</div>
                                    <div class="header-subtitle">RESIDENT IDENTIFICATION CARD</div>
                                </div>
                                
                                <!-- Badges -->
                                <div class="badges-section">
                                    @if($card['cardData']['is_senior'])
                                        <div class="badge senior">SENIOR</div>
                                    @endif
                                    @if($card['cardData']['is_pwd'])
                                        <div class="badge pwd">PWD</div>
                                    @endif
                                    @if($card['cardData']['is_4ps'])
                                        <div class="badge fourps">4Ps</div>
                                    @endif
                                    @if($card['cardData']['registered_voter'])
                                        <div class="badge voter">VOTER</div>
                                    @endif
                                </div>
                                
                                <!-- Main Content -->
                                <div class="card-body">
                                    <!-- Photo Section -->
                                    <div class="photo-section">
                                        <div class="photo-container">
                                            @if($card['photo']['has_photo'] && !$card['photo']['placeholder'])
                                                <img src="data:{{ $card['photo']['mime_type'] }};base64,{{ $card['photo']['content'] }}" alt="Photo" class="photo">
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
                                            <div class="full-name">{{ strtoupper($card['cardData']['full_name']) }}</div>
                                            <div class="card-number">{{ $card['cardData']['card_number'] }}</div>
                                        </div>
                                        
                                        <!-- Details -->
                                        <div class="details-grid">
                                            <div class="detail-row">
                                                <span class="detail-label">Birth Date:</span>
                                                <span class="detail-value">{{ $card['cardData']['birth_date'] }}</span>
                                            </div>
                                            <div class="detail-row">
                                                <span class="detail-label">Age:</span>
                                                <span class="detail-value">{{ $card['cardData']['age'] }} years</span>
                                            </div>
                                            <div class="detail-row">
                                                <span class="detail-label">Gender:</span>
                                                <span class="detail-value">{{ $card['cardData']['gender'] }}</span>
                                            </div>
                                            <div class="detail-row">
                                                <span class="detail-label">Blood Type:</span>
                                                <span class="detail-value">{{ $card['cardData']['blood_type'] ?? 'N/A' }}</span>
                                            </div>
                                            <div class="detail-row">
                                                <span class="detail-label">Address:</span>
                                                <span class="detail-value">{{ $card['cardData']['zone'] ? 'Zone ' . $card['cardData']['zone'] . ', ' : '' }}{{ $card['cardData']['barangay'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- QR Code -->
                                @if($card['qrCode']['content'])
                                <div class="qr-section">
                                    <div class="qr-code">
                                        <img src="data:image/png;base64,{{ $card['qrCode']['content'] }}" alt="QR Code">
                                    </div>
                                </div>
                                @endif
                                
                                <!-- Validity -->
                                <div class="validity-section">
                                    <div>Valid Until: {{ $card['cardData']['valid_until'] }}</div>
                                    <div>Security: {{ $card['cardData']['security_code'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                @if(count($cardPair) == 1)
                    <!-- Empty cell for odd number of cards -->
                    <div class="card-cell"></div>
                @endif
            </div>
        @endforeach
    </div>
    
    <!-- Page Footer -->
    <div class="page-footer">
        <strong>BARANGAY MANAGEMENT INFORMATION SYSTEM</strong> - Batch ID Card Generation<br>
        Generated: {{ $generated_at->format('F d, Y g:i A') }} | Total Cards: {{ $total_cards }} | 
        <strong>CONFIDENTIAL:</strong> This document contains personal information protected under RA 10173
    </div>
</body>
</html>
