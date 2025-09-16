<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background: transparent;
            font-family: Arial, sans-serif;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
        }

        .id-card-container {
            display: block;
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
        }

        .id-card-preview {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            border: 2px solid #1e40af;
            color: #1f2937;
            font-family: 'Times New Roman', serif;
            position: relative;
            display: block;
            box-sizing: border-box;
        }

        .id-card-header {
            background: #1e40af; /* Solid blue background - cleaner, more professional */
            padding: 5px;
            text-align: center;
            position: relative;
            color: white;
            height: 80px; /* Minimized header height (~12.5% of 638px height) */
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .id-card-header h1 {
            font-size: 14px;
            font-weight: bold;
            margin: 0;
            line-height: 0.9;
        }

        .id-card-header h2 {
            font-size: 10px;
            margin: 1px 0 0 0;
            opacity: 0.9;
            line-height: 0.9;
        }

        .manila-logo-header {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            width: 55px;
            height: 55px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Reduced border size for cleaner look */
        }

        .manila-logo-header img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .id-card-body {
            padding: 20px;
            display: flex;
            gap: 20px;
            background: white;
            height: 558px; /* Remaining height: 638 - 80 = 558px (maximum space for content) */
            font-size: 16px;
        }

        .id-card-photo {
            flex-shrink: 0;
            width: 150px; /* Further reduced to ensure full visibility of all parts */
        }

        .id-card-photo img {
            width: 100%;
            height: 200px; /* Reduced height for better proportions and fit */
            object-fit: cover;
            border-radius: 6px;
            border: 2px solid #1e40af;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);
        }

        .id-card-photo-placeholder {
            width: 100%;
            height: 200px;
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
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #1e40af;
            letter-spacing: 0.5px;
            line-height: 1.2;
            word-wrap: break-word;
        }

        .id-card-number {
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 1.2px;
            margin-bottom: 12px;
            color: #6b7280;
            background: #f3f4f6;
            padding: 4px 8px;
            border-radius: 4px;
            display: inline-block;
            font-family: 'Courier New', monospace;
        }

        .id-card-details {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 4px 12px;
            font-size: 16px;
            color: #374151;
            line-height: 1.4;
        }

        .id-card-label {
            font-weight: 600;
            color: #6b7280;
        }

        .id-card-badges {
            position: absolute;
            top: 12px;
            right: 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .id-card-badge {
            font-size: 14px;
            padding: 4px 8px;
            border-radius: 6px;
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

        /* QR code removed from front - will be on back side only */
    </style>
</head>
<body>
    <div class="id-card-container">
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
                <h2>{{ strtoupper($inhabitant->barangay?->name ?? 'UNKNOWN') }}</h2>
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

            <!-- QR Code removed from front side - appears on back only -->
        </div>
    </div>
</body>
</html>
