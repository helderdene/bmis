<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card Preview - {{ $inhabitant->full_name }}</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: #f9fafb;
        }

        .modal-id-card-container {
            position: relative;
            background: #f9fafb;
            padding: 20px;
            border-radius: 8px;
        }

        .id-card-preview {
            width: 3.375in;
            height: 2.125in;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            border: 2px solid #1e40af;
            color: #1f2937;
            font-family: 'Times New Roman', serif;
            position: relative;
        }

        .id-card-header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%);
            padding: 8px;
            text-align: center;
            position: relative;
            color: white;
            height: 0.7in;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .id-card-header h1 {
            font-size: 11px;
            font-weight: bold;
            margin: 0;
            line-height: 1.1;
        }

        .id-card-header h2 {
            font-size: 9px;
            margin: 2px 0 0 0;
            opacity: 0.9;
            line-height: 1.1;
        }

        .manila-logo-header {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            width: 35px;
            height: 35px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .manila-logo-header img {
            width: 25px;
            height: 25px;
            object-fit: contain;
        }

        .id-card-body {
            padding: 12px;
            display: flex;
            gap: 12px;
            background: white;
            height: 1.3in;
            font-size: 10px;
        }

        .id-card-photo {
            flex-shrink: 0;
            width: 1.0in;
        }

        .id-card-photo img {
            width: 100%;
            height: 1.2in;
            object-fit: cover;
            border-radius: 6px;
            border: 2px solid #1e40af;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);
        }

        .id-card-photo-placeholder {
            width: 100%;
            height: 1.2in;
            background: #f3f4f6;
            border-radius: 6px;
            border: 2px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #9ca3af;
        }

        .id-card-info {
            flex: 1;
            min-width: 0;
        }

        .id-card-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 4px;
            color: #1e40af;
            letter-spacing: 0.3px;
            line-height: 1.2;
        }

        .id-card-number {
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
            color: #6b7280;
            background: #f3f4f6;
            padding: 3px 6px;
            border-radius: 3px;
            display: inline-block;
            font-family: 'Courier New', monospace;
        }

        .id-card-details {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 3px 8px;
            font-size: 10px;
            color: #374151;
            line-height: 1.3;
        }

        .id-card-label {
            font-weight: 600;
            color: #6b7280;
        }

        .id-card-badges {
            position: absolute;
            top: 6px;
            right: 6px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .id-card-badge {
            font-size: 7px;
            padding: 2px 4px;
            border-radius: 3px;
            text-align: center;
            font-weight: bold;
            line-height: 1;
        }

        .id-card-badge.senior {
            background: #fbbf24;
            color: #92400e;
        }

        .id-card-badge.pwd {
            background: #60a5fa;
            color: #1e3a8a;
        }

        .id-card-badge.fourps {
            background: #34d399;
            color: #065f46;
        }

        .id-card-badge.voter {
            background: #a78bfa;
            color: #4c1d95;
        }

        .id-card-footer {
            padding: 8px 12px;
            background: #f8fafc;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: center;
            font-size: 7px;
            color: #6b7280;
            min-height: 0.2in;
        }

        .id-card-footer-center {
            display: flex;
            flex-direction: column;
            gap: 1px;
            text-align: center;
        }

        .id-card-footer-label {
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .id-card-footer-value {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: #374151;
        }

        .id-card-qr {
            position: absolute;
            bottom: 40px;
            right: 16px;
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 6px;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .id-card-qr img,
        .id-card-qr svg {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Back Side Styles */
        .id-card-body-back {
            padding: 12px;
            display: flex;
            gap: 12px;
            background: white;
            height: 1.425in;
            font-size: 10px;
        }

        .id-card-back-left {
            flex: 1;
        }

        .id-card-back-right {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 1.0in;
        }

        .id-card-qr-back {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .id-card-qr-back img {
            width: 80px;
            height: 80px;
            border-radius: 4px;
            border: 1px solid #e5e7eb;
        }

        .qr-label {
            font-size: 8px;
            color: #6b7280;
            text-align: center;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="modal-id-card-container">
        <!-- Front Side -->
        <div class="id-card-preview">
            <!-- Badges -->
            <div class="id-card-badges">
                @if($cardData['is_senior'])
                    <div class="id-card-badge senior">SENIOR</div>
                @endif
                @if($cardData['is_pwd'])
                    <div class="id-card-badge pwd">PWD</div>
                @endif
                @if($cardData['is_4ps'])
                    <div class="id-card-badge fourps">4Ps</div>
                @endif
                @if($cardData['registered_voter'])
                    <div class="id-card-badge voter">VOTER</div>
                @endif
            </div>

            <!-- Header -->
            <div class="id-card-header">
                <div class="manila-logo-header">
                    <img src="{{ asset('images/Barangay.svg') }}" alt="Barangay Logo">
                </div>
                <h1>REPUBLIC OF THE PHILIPPINES</h1>
                <h1>CITY OF MANILA</h1>
                <h2>BARANGAY {{ strtoupper($inhabitant->barangay?->name ?? 'UNKNOWN') }}</h2>
                <h2>RESIDENT IDENTIFICATION CARD</h2>
            </div>

            <!-- Body -->
            <div class="id-card-body">
                <!-- Photo -->
                <div class="id-card-photo">
                    @if($photo['has_photo'] && !$photo['placeholder'])
                        <img src="data:{{ $photo['mime_type'] }};base64,{{ $photo['content'] }}" alt="Photo">
                    @else
                        <div class="id-card-photo-placeholder">📷</div>
                    @endif
                </div>

                <!-- Information -->
                <div class="id-card-info">
                    <div class="id-card-name">{{ strtoupper($cardData['full_name']) }}</div>
                    <div class="id-card-number">{{ $cardData['card_number'] }}</div>
                    
                    <div class="id-card-details">
                        <div class="id-card-label">Birth Date:</div>
                        <div>{{ $cardData['birth_date'] ?? 'N/A' }}</div>
                        
                        <div class="id-card-label">Age:</div>
                        <div>{{ $cardData['age'] ?? 'N/A' }} years</div>
                        
                        <div class="id-card-label">Gender:</div>
                        <div>{{ $cardData['gender'] ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            <!-- QR Code -->
            @if($qrCode['svg_content'])
                <div class="id-card-qr">
                    {!! $qrCode['svg_content'] !!}
                </div>
            @endif
        </div>
    </div>
</body>
</html>
