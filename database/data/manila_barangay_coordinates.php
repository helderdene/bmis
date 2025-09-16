<?php

/**
 * Manila Barangay GPS Coordinates
 * 
 * This file contains the GPS coordinates for Manila's administrative districts.
 * Coordinates represent approximate center points for each district.
 * 
 * Data source: Google Maps and OpenStreetMap data for Manila districts
 * Coordinate system: WGS84 (GPS standard)
 */

return [
    // Administrative Districts with their approximate center coordinates
    'districts' => [
        'Tondo' => [
            'latitude' => 14.6286,
            'longitude' => 120.9472,
            'description' => 'Northern Manila, high-density residential and port area'
        ],
        'Sampaloc' => [
            'latitude' => 14.6100,
            'longitude' => 121.0058,
            'description' => 'University belt area, home to several universities'
        ],
        'Santa Cruz' => [
            'latitude' => 14.6016,
            'longitude' => 120.9828,
            'description' => 'Commercial district with shopping areas'
        ],
        'Quiapo' => [
            'latitude' => 14.5955,
            'longitude' => 120.9823,
            'description' => 'Religious and commercial center'
        ],
        'Binondo' => [
            'latitude' => 14.5954,
            'longitude' => 120.9738,
            'description' => 'Chinatown, oldest Chinatown in the world'
        ],
        'San Nicolas' => [
            'latitude' => 14.6022,
            'longitude' => 120.9710,
            'description' => 'Historic district with old churches'
        ],
        'Santa Ana' => [
            'latitude' => 14.5774,
            'longitude' => 121.0176,
            'description' => 'Residential area in eastern Manila'
        ],
        'Malate' => [
            'latitude' => 14.5721,
            'longitude' => 120.9859,
            'description' => 'Entertainment and nightlife district'
        ],
        'Ermita' => [
            'latitude' => 14.5832,
            'longitude' => 120.9795,
            'description' => 'Tourist belt and government center'
        ],
        'Paco' => [
            'latitude' => 14.5735,
            'longitude' => 120.9912,
            'description' => 'Mixed residential and commercial area'
        ],
        'Pandacan' => [
            'latitude' => 14.5836,
            'longitude' => 121.0015,
            'description' => 'Industrial area with oil depots'
        ],
        'Santa Mesa' => [
            'latitude' => 14.5951,
            'longitude' => 121.0145,
            'description' => 'University area, residential district'
        ],
        'San Miguel' => [
            'latitude' => 14.5890,
            'longitude' => 120.9885,
            'description' => 'Central Manila residential area'
        ],
        'San Andres' => [
            'latitude' => 14.5651,
            'longitude' => 120.9945,
            'description' => 'Southern Manila residential district'
        ],
        'Port Area' => [
            'latitude' => 14.5885,
            'longitude' => 120.9612,
            'description' => 'Manila port and shipping district'
        ],
        'Intramuros' => [
            'latitude' => 14.5918,
            'longitude' => 120.9747,
            'description' => 'Historic walled city, colonial heritage site'
        ],
    ],

    // Coordinate bounds for Manila city (for validation)
    'manila_bounds' => [
        'north' => 14.6500,   // Northern boundary
        'south' => 14.5400,   // Southern boundary  
        'east' => 121.0500,   // Eastern boundary
        'west' => 120.9300,   // Western boundary
    ],

    // Coordinate offset ranges for privacy (in decimal degrees)
    // These will be used to add random offsets to household coordinates
    'privacy_offsets' => [
        'latitude_range' => [-0.0020, 0.0020],   // ~±220 meters
        'longitude_range' => [-0.0020, 0.0020],  // ~±220 meters  
        'description' => 'Random offset applied to household coordinates for privacy protection'
    ],

    // Administrative district groupings
    'district_groups' => [
        'northern' => ['Tondo', 'Sampaloc', 'Santa Cruz', 'San Nicolas'],
        'central' => ['Quiapo', 'Binondo', 'San Miguel', 'Santa Mesa'],
        'southern' => ['Malate', 'Ermita', 'Paco', 'Pandacan', 'Santa Ana', 'San Andres'],
        'historic' => ['Intramuros', 'Port Area'],
    ],

    // Metadata
    'metadata' => [
        'source' => 'Google Maps and OpenStreetMap data',
        'coordinate_system' => 'WGS84',
        'accuracy' => 'District center approximation (~100-500m accuracy)',
        'last_updated' => '2025-09-15',
        'total_districts' => 16,
        'notes' => 'Coordinates represent approximate geographic centers of each administrative district'
    ]
];
