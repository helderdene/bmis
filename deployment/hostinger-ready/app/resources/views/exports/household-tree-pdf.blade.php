<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Family Tree - Household {{ $household->household_number }}</title>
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
        
        .tree-title {
            background-color: #1e40af;
            color: white;
            padding: 12px;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            border-radius: 6px;
        }
        
        .household-info {
            background-color: #f8fafc;
            border: 2px solid #e2e8f0;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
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
        
        .summary-stats {
            background-color: #f0f9ff;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .stats-grid {
            display: table;
            width: 100%;
        }
        
        .stats-row {
            display: table-row;
        }
        
        .stat-cell {
            display: table-cell;
            text-align: center;
            padding: 8px;
            border-right: 1px solid #e2e8f0;
        }
        
        .stat-cell:last-child {
            border-right: none;
        }
        
        .stat-number {
            font-size: 18px;
            font-weight: bold;
            color: #1e40af;
        }
        
        .stat-label {
            font-size: 9px;
            color: #666;
            margin-top: 2px;
        }
        
        .tree-container {
            margin: 20px 0;
            page-break-inside: avoid;
        }
        
        .tree-level {
            display: table;
            width: 100%;
            margin: 15px 0;
        }
        
        .tree-couple {
            display: table-row;
        }
        
        .person-cell {
            display: table-cell;
            width: 50%;
            padding: 10px;
            vertical-align: top;
        }
        
        .person-node {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px;
            margin: 0 auto;
            width: 180px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .person-node.head {
            border-color: #fbbf24;
            background: #fef3c7;
        }
        
        .person-node.spouse {
            border-color: #ec4899;
            background: #fce7f3;
        }
        
        .person-node.child {
            border-color: #10b981;
            background: #d1fae5;
        }
        
        .person-name {
            font-weight: bold;
            font-size: 13px;
            margin-bottom: 5px;
            color: #1f2937;
        }
        
        .person-relationship {
            font-size: 10px;
            color: #6b7280;
            margin-bottom: 5px;
            text-transform: uppercase;
            font-weight: 600;
        }
        
        .person-details {
            font-size: 9px;
            color: #9ca3af;
            line-height: 1.3;
        }
        
        .person-badges {
            margin-top: 8px;
        }
        
        .person-badge {
            display: inline-block;
            font-size: 7px;
            padding: 2px 6px;
            margin: 1px 2px;
            border-radius: 8px;
            font-weight: bold;
        }
        
        .badge-senior { background-color: #fef3c7; color: #92400e; }
        .badge-pwd { background-color: #dbeafe; color: #1e40af; }
        .badge-4ps { background-color: #dcfce7; color: #166534; }
        .badge-voter { background-color: #e0e7ff; color: #3730a3; }
        .badge-primary { background-color: #fdf4ff; color: #86198f; }
        
        .children-section {
            margin-top: 20px;
            border-top: 2px solid #d1d5db;
            padding-top: 15px;
        }
        
        .children-title {
            text-align: center;
            font-weight: bold;
            color: #374151;
            margin-bottom: 15px;
        }
        
        .children-grid {
            display: table;
            width: 100%;
        }
        
        .children-row {
            display: table-row;
        }
        
        .child-cell {
            display: table-cell;
            width: 33.33%;
            padding: 5px;
            vertical-align: top;
        }
        
        .unconnected-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px dashed #d1d5db;
        }
        
        .unconnected-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            color: #6b7280;
            margin-bottom: 15px;
        }
        
        .members-list {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 15px;
            margin-top: 20px;
        }
        
        .members-title {
            font-weight: bold;
            color: #374151;
            margin-bottom: 10px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
        }
        
        .member-item {
            display: table;
            width: 100%;
            padding: 5px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .member-item:last-child {
            border-bottom: none;
        }
        
        .member-name {
            display: table-cell;
            width: 40%;
            font-weight: 600;
            color: #1f2937;
        }
        
        .member-relationship {
            display: table-cell;
            width: 30%;
            color: #6b7280;
        }
        
        .member-age {
            display: table-cell;
            width: 15%;
            color: #9ca3af;
            text-align: center;
        }
        
        .member-badges {
            display: table-cell;
            width: 15%;
            text-align: right;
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
    <div class="watermark">BMIS FAMILY TREE</div>

    <!-- Header -->
    <div class="header">
        <h1>REPUBLIC OF THE PHILIPPINES</h1>
        <h2>CITY OF MANILA</h2>
        <div class="subtitle">BARANGAY MANAGEMENT INFORMATION SYSTEM</div>
    </div>

    <!-- Tree Title -->
    <div class="tree-title">
        FAMILY TREE - HOUSEHOLD {{ $household->household_number }}
    </div>

    <!-- Household Information -->
    <div class="household-info">
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Household Number:</div>
                <div class="info-value">{{ $household->household_number }}</div>
                <div class="info-label">Barangay:</div>
                <div class="info-value">{{ $household->barangay?->name ?? 'Not Assigned' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Address:</div>
                <div class="info-value">{{ $household->address ?? 'Not Specified' }}</div>
                <div class="info-label">Zone:</div>
                <div class="info-value">{{ $household->zone ?? 'Not Specified' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Household Head:</div>
                <div class="info-value">{{ $familySummary['head'] ?? 'Not Assigned' }}</div>
                <div class="info-label">Generated:</div>
                <div class="info-value">{{ $generated_at->format('F d, Y g:i A') }}</div>
            </div>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="summary-stats">
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stat-cell">
                    <div class="stat-number">{{ $familySummary['total_members'] }}</div>
                    <div class="stat-label">Total Members</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-number">{{ $familySummary['adults_count'] }}</div>
                    <div class="stat-label">Adults</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-number">{{ $familySummary['children_count'] }}</div>
                    <div class="stat-label">Children</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-number">{{ $familySummary['seniors_count'] }}</div>
                    <div class="stat-label">Senior Citizens</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-number">{{ $treeData['metadata']['generations'] ?? 1 }}</div>
                    <div class="stat-label">Generations</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Family Tree -->
    @if($treeData['success'] && !empty($treeData['tree']))
        @foreach($treeData['tree'] as $node)
            @if(isset($node['type']) && $node['type'] === 'unconnected_group')
                <div class="unconnected-section">
                    <div class="unconnected-title">{{ $node['title'] }}</div>
                    <div class="children-grid">
                        @foreach(array_chunk($node['members'], 3) as $memberChunk)
                            <div class="children-row">
                                @foreach($memberChunk as $member)
                                    <div class="child-cell">
                                        <div class="person-node unconnected">
                                            <div class="person-name">{{ $member['name'] }}</div>
                                            <div class="person-relationship">{{ $member['relationship_display'] }}</div>
                                            <div class="person-details">
                                                Age: {{ $member['age'] ?? 'Unknown' }}<br>
                                                Gender: {{ ucfirst($member['gender']) }}<br>
                                                Status: {{ ucfirst($member['status']) }}
                                            </div>
                                            @if(!empty($member['badges']))
                                                <div class="person-badges">
                                                    @foreach($member['badges'] as $badge)
                                                        <span class="person-badge badge-{{ $badge['type'] }}">{{ $badge['label'] }}</span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                                @for($i = count($memberChunk); $i < 3; $i++)
                                    <div class="child-cell"></div>
                                @endfor
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="tree-container">
                    <!-- Parents Level -->
                    <div class="tree-level">
                        <div class="tree-couple">
                            <div class="person-cell">
                                <div class="person-node head">
                                    <div class="person-name">{{ $node['name'] }}</div>
                                    <div class="person-relationship">{{ $node['relationship_display'] }}</div>
                                    <div class="person-details">
                                        Age: {{ $node['age'] ?? 'Unknown' }}<br>
                                        Gender: {{ ucfirst($node['gender']) }}<br>
                                        Status: {{ ucfirst($node['status']) }}
                                        @if($node['member_since'])
                                            <br>Member since: {{ \Carbon\Carbon::parse($node['member_since'])->format('M Y') }}
                                        @endif
                                    </div>
                                    @if(!empty($node['badges']))
                                        <div class="person-badges">
                                            @foreach($node['badges'] as $badge)
                                                <span class="person-badge badge-{{ $badge['type'] }}">{{ $badge['label'] }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            @if(isset($node['spouse']))
                                <div class="person-cell">
                                    <div class="person-node spouse">
                                        <div class="person-name">{{ $node['spouse']['name'] }}</div>
                                        <div class="person-relationship">{{ $node['spouse']['relationship_display'] }}</div>
                                        <div class="person-details">
                                            Age: {{ $node['spouse']['age'] ?? 'Unknown' }}<br>
                                            Gender: {{ ucfirst($node['spouse']['gender']) }}<br>
                                            Status: {{ ucfirst($node['spouse']['status']) }}
                                            @if($node['spouse']['member_since'])
                                                <br>Member since: {{ \Carbon\Carbon::parse($node['spouse']['member_since'])->format('M Y') }}
                                            @endif
                                        </div>
                                        @if(!empty($node['spouse']['badges']))
                                            <div class="person-badges">
                                                @foreach($node['spouse']['badges'] as $badge)
                                                    <span class="person-badge badge-{{ $badge['type'] }}">{{ $badge['label'] }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Children Level -->
                    @if(isset($node['children']) && !empty($node['children']))
                        <div class="children-section">
                            <div class="children-title">Children ({{ count($node['children']) }})</div>
                            <div class="children-grid">
                                @foreach(array_chunk($node['children'], 3) as $childChunk)
                                    <div class="children-row">
                                        @foreach($childChunk as $child)
                                            <div class="child-cell">
                                                <div class="person-node child">
                                                    <div class="person-name">{{ $child['name'] }}</div>
                                                    <div class="person-relationship">{{ $child['relationship_display'] }}</div>
                                                    <div class="person-details">
                                                        Age: {{ $child['age'] ?? 'Unknown' }}<br>
                                                        Gender: {{ ucfirst($child['gender']) }}<br>
                                                        Status: {{ ucfirst($child['status']) }}
                                                    </div>
                                                    @if(!empty($child['badges']))
                                                        <div class="person-badges">
                                                            @foreach($child['badges'] as $badge)
                                                                <span class="person-badge badge-{{ $badge['type'] }}">{{ $badge['label'] }}</span>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                        @for($i = count($childChunk); $i < 3; $i++)
                                            <div class="child-cell"></div>
                                        @endfor
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        @endforeach
    @else
        <div style="text-align: center; padding: 40px;">
            <h3>No Family Tree Data Available</h3>
            <p>This household doesn't have sufficient relationship data to generate a family tree.</p>
        </div>
    @endif

    <!-- All Members List -->
    <div class="members-list">
        <div class="members-title">All Household Members</div>
        @foreach($familySummary['primary_relationships'] as $member)
            <div class="member-item">
                <div class="member-name">{{ $member['name'] }}</div>
                <div class="member-relationship">{{ ucfirst(str_replace('_', ' ', $member['relationship'])) }}</div>
                <div class="member-age">{{ $member['age'] ?? 'N/A' }}</div>
                <div class="member-badges">
                    <!-- Could add badges here based on member data -->
                </div>
            </div>
        @endforeach
    </div>

    <!-- Footer -->
    <div class="footer">
        <div>
            <strong>OFFICIAL FAMILY TREE</strong> - Generated by Barangay Management Information System (BMIS)<br>
            {{ $generated_at->format('F d, Y g:i A') }} | Household ID: {{ $household->id }}-{{ $generated_at->format('Ymd-His') }}
        </div>
        <div style="margin-top: 5px;">
            <strong>CONFIDENTIAL:</strong> This document contains personal information protected under RA 10173 (Data Privacy Act of 2012)
        </div>
    </div>
</body>
</html>
