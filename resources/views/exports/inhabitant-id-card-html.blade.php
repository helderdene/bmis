<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card - {{ $inhabitant->full_name }}</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: white;
            font-size: 12px;
            line-height: 1.2;
            color: #000;
        }
        
        .id-card {
            width: 342px;  /* 85.60mm * 4 for high resolution */
            height: 216px; /* 53.98mm * 4 for high resolution */
            position: relative;
            border: 2px solid #000;
            box-sizing: border-box;
            overflow: hidden;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%);
            color: white;
            margin: 0;
        }

        .card-header {
            background: rgba(255, 255, 255, 0.15);
            padding: 8px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            height: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .header-title {
            font-size: 10px;
            font-weight: bold;
            margin: 0;
            line-height: 1.1;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        .header-subtitle {
            font-size: 8px;
            margin: 1px 0 0 0;
            opacity: 0.95;
            line-height: 1.1;
        }

        .manila-logo {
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
            background-image: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEyIDJMMTMuMDkgOC4yNkwyMCA5TDEzLjA5IDE1Ljc0TDEyIDIyTDEwLjkxIDE1Ljc0TDQgOUwxMC45MSA4LjI2TDEyIDJaIiBmaWxsPSJ3aGl0ZSIvPgo8L3N2Zz4K');
            background-repeat: no-repeat;
            background-position: center;
            background-size: 20px 20px;
        }

        .card-body {
            padding: 12px;
            display: flex;
            gap: 12px;
            background: white;
            height: calc(216px - 50px - 24px);
            color: #000;
        }

        .photo-section {
            flex-shrink: 0;
            width: 70px;
            height: 90px;
            position: relative;
        }

        .photo-frame {
            width: 100%;
            height: 100%;
            border: 2px solid #1e40af;
            border-radius: 6px;
            overflow: hidden;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-placeholder {
            color: #9ca3af;
            font-size: 24px;
        }

        .info-section {
            flex: 1;
            min-width: 0;
        }

        .resident-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 4px;
            color: #1e40af;
            letter-spacing: 0.3px;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .card-number {
            font-size: 8px;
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

        .resident-details {
            font-size: 9px;
            color: #374151;
            line-height: 1.4;
        }

        .detail-row {
            margin-bottom: 2px;
        }

        .detail-label {
            font-weight: 600;
            color: #6b7280;
            display: inline-block;
            width: 60px;
        }

        .badges {
            position: absolute;
            top: 55px;
            right: 6px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .badge {
            font-size: 6px;
            padding: 2px 4px;
            border-radius: 3px;
            text-align: center;
            font-weight: bold;
            line-height: 1;
            color: white;
        }

        .badge-senior {
            background: #fbbf24;
            color: #92400e;
        }

        .badge-pwd {
            background: #60a5fa;
            color: #1e3a8a;
        }

        .badge-4ps {
            background: #34d399;
            color: #065f46;
        }

        .badge-voter {
            background: #a78bfa;
            color: #4c1d95;
        }

        .qr-code {
            position: absolute;
            bottom: 8px;
            right: 8px;
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 6px;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e5e7eb;
        }

        .qr-code svg,
        .qr-code img {
            width: 100%;
            height: 100%;
        }

        .qr-placeholder {
            width: 100%;
            height: 100%;
            background: #f3f4f6;
            border: 1px dashed #9ca3af;
            border-radius: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            color: #6b7280;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="id-card">
        <!-- Header -->
        <div class="card-header">
            <div class="manila-logo"></div>
            <div class="header-title">REPUBLIC OF THE PHILIPPINES</div>
            <div class="header-title">CITY OF MANILA</div>
            <div class="header-subtitle">BARANGAY {{ strtoupper($cardData['barangay'] ?? 'UNKNOWN') }}</div>
            <div class="header-subtitle">RESIDENT IDENTIFICATION CARD</div>
        </div>

        <!-- Badges -->
        <div class="badges">
            @if($cardData['is_senior'])
                <div class="badge badge-senior">SENIOR</div>
            @endif
            @if($cardData['is_pwd'])
                <div class="badge badge-pwd">PWD</div>
            @endif
            @if($cardData['is_4ps'])
                <div class="badge badge-4ps">4PS</div>
            @endif
            @if($cardData['registered_voter'])
                <div class="badge badge-voter">VOTER</div>
            @endif
        </div>

        <!-- Body -->
        <div class="card-body">
            <!-- Photo -->
            <div class="photo-section">
                <div class="photo-frame">
                    @if($photo['has_photo'] && !$photo['placeholder'])
                        <img src="data:{{ $photo['mime_type'] }};base64,{{ $photo['content'] }}" alt="Photo">
                    @else
                        <div class="photo-placeholder">📷</div>
                    @endif
                </div>
            </div>

            <!-- Information -->
            <div class="info-section">
                <div class="resident-name">{{ $cardData['full_name'] }}</div>
                <div class="card-number">{{ $cardData['card_number'] }}</div>
                
                <div class="resident-details">
                    <div class="detail-row">
                        <span class="detail-label">Birth Date:</span>
                        <span>{{ $cardData['birth_date'] ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Age:</span>
                        <span>{{ $cardData['age'] ?? 'N/A' }} years</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Gender:</span>
                        <span>{{ $cardData['gender'] ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Address:</span>
                        <span>{{ Str::limit($cardData['address'] ?? '', 35) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- QR Code -->
        <div class="qr-code">
            @if($qrCode['svg_content'])
                {!! $qrCode['svg_content'] !!}
            @else
                <div class="qr-placeholder">QR<br>CODE</div>
            @endif
        </div>
    </div>
</body>
</html>