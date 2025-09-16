# Household Coordinate Setup Guide

This guide explains how to add latitude and longitude coordinates to existing households based on their barangay locations.

## Overview

The BMIS system now supports geographic coordinates for both barangays and households. This enables:
- Mapping households on geographic visualizations
- Spatial analysis and reporting
- Location-based services and queries
- Geographic data export for GIS applications

## Commands Available

### 1. Populate Barangay Coordinates

```bash
php artisan barangays:populate-coordinates
```

This command populates latitude and longitude coordinates for all Manila barangays based on their administrative districts.

**Options:**
- `--force` - Update coordinates even if they already exist
- `--district=DISTRICT` - Update only specific district (e.g., "Tondo")
- `--dry-run` - Preview what would be updated without making changes

**Examples:**
```bash
# Populate coordinates for all barangays without coordinates
php artisan barangays:populate-coordinates

# Update coordinates for Tondo district only
php artisan barangays:populate-coordinates --district="Tondo"

# Force update all barangays (including those with existing coordinates)
php artisan barangays:populate-coordinates --force

# Preview changes without applying them
php artisan barangays:populate-coordinates --dry-run
```

### 2. Update Household Coordinates

```bash
php artisan households:update-coordinates
```

This command updates household coordinates based on their barangay's coordinates, with privacy offsets applied.

**Options:**
- `--force` - Update coordinates even if they already exist
- `--barangay=ID` - Update households for specific barangay ID
- `--district=DISTRICT` - Update households for specific district
- `--batch-size=100` - Number of households to process per batch
- `--dry-run` - Preview what would be updated without making changes

**Examples:**
```bash
# Update coordinates for all households without coordinates
php artisan households:update-coordinates

# Update households in specific barangay
php artisan households:update-coordinates --barangay=123

# Update households in specific district
php artisan households:update-coordinates --district="Malate"

# Force update all households with larger batch size
php artisan households:update-coordinates --force --batch-size=200

# Preview changes without applying them
php artisan households:update-coordinates --dry-run
```

## Setup Process

### Step 1: Populate Barangay Coordinates
First, ensure all barangays have coordinates:

```bash
php artisan barangays:populate-coordinates
```

This will:
- Add latitude/longitude to all 905 Manila barangays
- Use district center coordinates with small random offsets
- Validate coordinates are within Manila bounds

### Step 2: Update Household Coordinates
Then, update household coordinates based on their barangays:

```bash
php artisan households:update-coordinates
```

This will:
- Add latitude/longitude to all households
- Apply privacy offsets (±220 meters) to protect exact locations
- Set `location_accuracy` to 'geocoded'
- Add explanatory notes in `map_notes` field

## Privacy and Security

### Privacy Offsets
Household coordinates are intentionally offset from their barangay center by ±220 meters (±0.002 decimal degrees) to:
- Protect exact household locations
- Maintain privacy while enabling spatial analysis
- Comply with data protection best practices

### Data Accuracy
- **Barangay coordinates**: District center approximation (~100-500m accuracy)
- **Household coordinates**: Barangay-based with privacy offset (~220m radius)
- **Location accuracy field**: Set to 'geocoded' for auto-generated coordinates

## Database Schema

### Barangays Table
- `latitude` (decimal, 10,8) - Barangay center latitude
- `longitude` (decimal, 11,8) - Barangay center longitude

### Households Table  
- `latitude` (decimal, 10,8) - Household latitude with privacy offset
- `longitude` (decimal, 11,8) - Household longitude with privacy offset
- `location_accuracy` (enum) - Accuracy level: 'manual', 'gps_device', 'google_maps', 'geocoded', 'approximate'
- `map_notes` (text) - Notes about coordinate source and accuracy

## Coordinate Data Source

Coordinates are based on:
- **Data source**: Google Maps and OpenStreetMap data
- **Coordinate system**: WGS84 (GPS standard)
- **Coverage**: All 16 Manila administrative districts
- **Accuracy**: District center approximation

### Manila Bounds
- **North**: 14.65°N
- **South**: 14.54°N  
- **East**: 121.05°E
- **West**: 120.93°E

## Troubleshooting

### No Barangays Found to Update
```bash
❌ No barangays found to update
```
- Barangays may already have coordinates
- Use `--force` to update existing coordinates
- Check if barangays exist in database

### No Households Found to Update  
```bash
❌ No households found to update
💡 Tip: Run "php artisan barangays:populate-coordinates" first
```
- Run barangay coordinate population first
- Check if households exist in database
- Ensure households are linked to barangays with coordinates

### Coordinates Out of Bounds
```bash
❌ Generated coordinates out of bounds for Barangay X
```
- Indicates coordinate generation error
- Check district coordinate data in `database/data/manila_barangay_coordinates.php`
- Verify Manila bounds configuration

## Verification

### Check Coordinate Population
```bash
# Using Tinker
php artisan tinker
>>> App\Models\Barangay::whereNotNull('latitude')->count()
>>> App\Models\Household::whereNotNull('latitude')->count()

# Check sample coordinates
>>> App\Models\Household::with('barangay')->whereNotNull('latitude')->first(['household_id', 'latitude', 'longitude', 'barangay_id'])
```

### Validate Manila Bounds
```bash
php artisan tinker
>>> App\Models\Barangay::whereNotNull('latitude')->get()->every(fn($b) => $b->isWithinManilaBounds())
>>> App\Models\Household::whereNotNull('latitude')->get()->every(fn($h) => $h->isWithinManilaBounds())
```

## Integration

### Using Coordinates in Code
```php
// Get households with coordinates
$households = Household::whereNotNull('latitude')->whereNotNull('longitude')->get();

// Find nearby households
$household = Household::find(1);
$nearby = $household->nearbyHouseholds(1.0); // Within 1km

// Check if coordinates are valid
if ($household->isWithinManilaBounds()) {
    // Use coordinates for mapping
}

// Get formatted coordinates
echo $household->coordinates; // "14.5832, 120.9795"
```

### Map Integration
The coordinates can be used with:
- Google Maps API
- OpenStreetMap/Leaflet
- GIS applications (QGIS, ArcGIS)
- Location-based analytics

## Data Export

Coordinates can be exported through:
- Excel exports (already includes lat/lng columns)
- API endpoints (coordinates included in household data)
- Database queries for GIS integration
- CSV exports for external mapping tools
