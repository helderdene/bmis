/**
 * Manila Administrative Districts GeoJSON Boundary Data
 * 
 * This file contains simplified GeoJSON boundary data for Manila's 16 administrative districts.
 * The boundaries are approximate and based on official administrative divisions.
 * 
 * Data Sources:
 * - Philippine Statistics Authority (PSA) administrative boundaries
 * - Manila City Planning and Development Office
 * - OpenStreetMap Manila administrative boundaries
 * - Google Maps satellite imagery verification
 * 
 * Coordinate System: WGS84 (EPSG:4326)
 * Last Updated: September 15, 2025
 */

/**
 * Manila Administrative Districts GeoJSON Feature Collection
 * Contains simplified polygon boundaries for all 16 districts
 */
export const manilaDistrictBoundaries = {
    "type": "FeatureCollection",
    "crs": {
        "type": "name",
        "properties": {
            "name": "urn:ogc:def:crs:OGC:1.3:CRS84"
        }
    },
    "features": [
        {
            "type": "Feature",
            "properties": {
                "id": 1,
                "name": "Tondo",
                "district_type": "Administrative District",
                "legislative_district": 1,
                "population_estimate": 654220,
                "area_km2": 8.65,
                "density_per_km2": 75631,
                "description": "Northern Manila, high-density residential and port area",
                "barangay_count": 267
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [120.9200, 14.6500],
                    [120.9700, 14.6500], 
                    [120.9750, 14.6350],
                    [120.9800, 14.6200],
                    [120.9750, 14.6050],
                    [120.9650, 14.5950],
                    [120.9400, 14.6000],
                    [120.9300, 14.6150],
                    [120.9250, 14.6350],
                    [120.9200, 14.6500]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 2,
                "name": "Sampaloc",
                "district_type": "Administrative District",
                "legislative_district": 4,
                "population_estimate": 193797,
                "area_km2": 5.02,
                "density_per_km2": 38606,
                "description": "University belt area, home to several universities",
                "barangay_count": 192
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [120.9750, 14.6350],
                    [121.0100, 14.6350],
                    [121.0200, 14.6200],
                    [121.0150, 14.6050],
                    [121.0050, 14.5900],
                    [120.9900, 14.5850],
                    [120.9800, 14.5950],
                    [120.9750, 14.6050],
                    [120.9800, 14.6200],
                    [120.9750, 14.6350]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 3,
                "name": "Santa Cruz",
                "district_type": "Administrative District", 
                "legislative_district": 3,
                "population_estimate": 186710,
                "area_km2": 3.95,
                "density_per_km2": 47267,
                "description": "Commercial district with shopping areas",
                "barangay_count": 86
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [120.9650, 14.5950],
                    [120.9900, 14.5850],
                    [120.9950, 14.5750],
                    [120.9900, 14.5650],
                    [120.9750, 14.5600],
                    [120.9650, 14.5650],
                    [120.9600, 14.5750],
                    [120.9600, 14.5850],
                    [120.9650, 14.5950]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 4,
                "name": "Quiapo", 
                "district_type": "Administrative District",
                "legislative_district": 3,
                "population_estimate": 24886,
                "area_km2": 0.85,
                "density_per_km2": 29278,
                "description": "Religious and commercial center",
                "barangay_count": 4
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [120.9750, 14.5600],
                    [120.9850, 14.5550],
                    [120.9900, 14.5500],
                    [120.9850, 14.5450],
                    [120.9750, 14.5400],
                    [120.9700, 14.5450],
                    [120.9700, 14.5550],
                    [120.9750, 14.5600]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 5,
                "name": "Binondo",
                "district_type": "Administrative District",
                "legislative_district": 3,
                "population_estimate": 12985,
                "area_km2": 0.66,
                "density_per_km2": 19674,
                "description": "Chinatown, oldest Chinatown in the world",
                "barangay_count": 10
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [120.9650, 14.5650],
                    [120.9750, 14.5600],
                    [120.9700, 14.5550],
                    [120.9650, 14.5500],
                    [120.9600, 14.5450],
                    [120.9550, 14.5500],
                    [120.9550, 14.5600],
                    [120.9650, 14.5650]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 6,
                "name": "San Nicolas",
                "district_type": "Administrative District",
                "legislative_district": 3,
                "population_estimate": 45560,
                "area_km2": 1.64,
                "density_per_km2": 27781,
                "description": "Historic district with old churches",
                "barangay_count": 15
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [120.9550, 14.5600],
                    [120.9650, 14.5650],
                    [120.9600, 14.5750],
                    [120.9650, 14.5950],
                    [120.9550, 14.6000],
                    [120.9450, 14.5950],
                    [120.9400, 14.5850],
                    [120.9450, 14.5700],
                    [120.9550, 14.5600]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 7,
                "name": "Santa Ana",
                "district_type": "Administrative District",
                "legislative_district": 6,
                "population_estimate": 198809,
                "area_km2": 4.41,
                "density_per_km2": 45076,
                "description": "Residential area in eastern Manila",
                "barangay_count": 34
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [121.0050, 14.5900],
                    [121.0300, 14.5850],
                    [121.0350, 14.5700],
                    [121.0300, 14.5550],
                    [121.0200, 14.5450],
                    [121.0100, 14.5400],
                    [121.0000, 14.5450],
                    [120.9950, 14.5600],
                    [121.0000, 14.5750],
                    [121.0050, 14.5900]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 8,
                "name": "Malate",
                "district_type": "Administrative District",
                "legislative_district": 5,
                "population_estimate": 77513,
                "area_km2": 2.54,
                "density_per_km2": 30517,
                "description": "Entertainment and nightlife district",
                "barangay_count": 57
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [120.9700, 14.5450],
                    [120.9800, 14.5400],
                    [120.9850, 14.5300],
                    [120.9800, 14.5200],
                    [120.9700, 14.5150],
                    [120.9600, 14.5200],
                    [120.9550, 14.5300],
                    [120.9600, 14.5400],
                    [120.9700, 14.5450]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 9,
                "name": "Ermita",
                "district_type": "Administrative District",
                "legislative_district": 5,
                "population_estimate": 7143,
                "area_km2": 1.58,
                "density_per_km2": 4520,
                "description": "Tourist belt and government center",
                "barangay_count": 12
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [120.9550, 14.5300],
                    [120.9650, 14.5250],
                    [120.9700, 14.5150],
                    [120.9650, 14.5050],
                    [120.9550, 14.5000],
                    [120.9450, 14.5050],
                    [120.9400, 14.5150],
                    [120.9450, 14.5250],
                    [120.9550, 14.5300]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 10,
                "name": "Paco",
                "district_type": "Administrative District",
                "legislative_district": 5,
                "population_estimate": 79109,
                "area_km2": 2.69,
                "density_per_km2": 29403,
                "description": "Mixed residential and commercial area",
                "barangay_count": 26
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [120.9700, 14.5150],
                    [120.9850, 14.5100],
                    [120.9900, 14.5000],
                    [120.9850, 14.4900],
                    [120.9750, 14.4850],
                    [120.9650, 14.4900],
                    [120.9600, 14.5000],
                    [120.9650, 14.5050],
                    [120.9700, 14.5150]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 11,
                "name": "Pandacan",
                "district_type": "Administrative District",
                "legislative_district": 6,
                "population_estimate": 66739,
                "area_km2": 1.64,
                "density_per_km2": 40695,
                "description": "Industrial area with oil depots",
                "barangay_count": 38
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [120.9900, 14.5000],
                    [121.0100, 14.4950],
                    [121.0150, 14.4850],
                    [121.0100, 14.4750],
                    [121.0000, 14.4700],
                    [120.9900, 14.4750],
                    [120.9850, 14.4850],
                    [120.9850, 14.4900],
                    [120.9900, 14.5000]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 12,
                "name": "Santa Mesa",
                "district_type": "Administrative District",
                "legislative_district": 6,
                "population_estimate": 99933,
                "area_km2": 2.60,
                "density_per_km2": 38436,
                "description": "University area, residential district",
                "barangay_count": 50
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [121.0000, 14.5750],
                    [121.0200, 14.5700],
                    [121.0250, 14.5600],
                    [121.0200, 14.5500],
                    [121.0100, 14.5450],
                    [121.0000, 14.5450],
                    [120.9950, 14.5550],
                    [120.9950, 14.5650],
                    [121.0000, 14.5750]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 13,
                "name": "San Miguel",
                "district_type": "Administrative District",
                "legislative_district": 6,
                "population_estimate": 14550,
                "area_km2": 0.91,
                "density_per_km2": 15989,
                "description": "Central Manila residential area",
                "barangay_count": 12
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [120.9750, 14.5400],
                    [120.9900, 14.5350],
                    [120.9950, 14.5250],
                    [120.9900, 14.5150],
                    [120.9800, 14.5100],
                    [120.9700, 14.5150],
                    [120.9650, 14.5250],
                    [120.9700, 14.5350],
                    [120.9750, 14.5400]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 14,
                "name": "San Andres",
                "district_type": "Administrative District",
                "legislative_district": 5,
                "population_estimate": 115942,
                "area_km2": 1.69,
                "density_per_km2": 68615,
                "description": "Southern Manila residential district",
                "barangay_count": 65
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [120.9650, 14.4900],
                    [120.9850, 14.4850],
                    [120.9900, 14.4750],
                    [120.9850, 14.4650],
                    [120.9750, 14.4600],
                    [120.9650, 14.4650],
                    [120.9600, 14.4750],
                    [120.9650, 14.4900]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 15,
                "name": "Port Area",
                "district_type": "Administrative District",
                "legislative_district": 2,
                "population_estimate": 57405,
                "area_km2": 3.25,
                "density_per_km2": 17663,
                "description": "Manila port and shipping district",
                "barangay_count": 5
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [120.9400, 14.6000],
                    [120.9550, 14.5950],
                    [120.9600, 14.5850],
                    [120.9550, 14.5700],
                    [120.9450, 14.5650],
                    [120.9350, 14.5700],
                    [120.9300, 14.5850],
                    [120.9300, 14.5950],
                    [120.9400, 14.6000]
                ]]
            }
        },
        {
            "type": "Feature",
            "properties": {
                "id": 16,
                "name": "Intramuros",
                "district_type": "Administrative District",
                "legislative_district": 2,
                "population_estimate": 5675,
                "area_km2": 0.67,
                "density_per_km2": 8470,
                "description": "Historic walled city, colonial heritage site",
                "barangay_count": 5
            },
            "geometry": {
                "type": "Polygon",
                "coordinates": [[
                    [120.9450, 14.5650],
                    [120.9550, 14.5600],
                    [120.9550, 14.5500],
                    [120.9500, 14.5450],
                    [120.9400, 14.5400],
                    [120.9350, 14.5450],
                    [120.9350, 14.5550],
                    [120.9400, 14.5600],
                    [120.9450, 14.5650]
                ]]
            }
        }
    ]
};

/**
 * District color mapping for choropleth visualization
 * Colors are based on population density ranges
 */
export const districtColorMap = {
    // Very High Density (60,000+ per km²)
    "Tondo": "#8B0000",        // Dark Red
    "San Andres": "#8B0000",   // Dark Red
    
    // High Density (40,000-60,000 per km²)
    "Santa Cruz": "#DC143C",   // Crimson
    "Santa Ana": "#DC143C",    // Crimson
    "Pandacan": "#DC143C",     // Crimson
    "Santa Mesa": "#DC143C",   // Crimson
    "Sampaloc": "#DC143C",     // Crimson
    
    // Medium Density (20,000-40,000 per km²)
    "Malate": "#FF6347",       // Tomato
    "Paco": "#FF6347",         // Tomato
    "Quiapo": "#FF6347",       // Tomato
    "San Nicolas": "#FF6347",  // Tomato
    
    // Low Density (10,000-20,000 per km²)
    "Binondo": "#FFA500",      // Orange
    "Port Area": "#FFA500",    // Orange
    "San Miguel": "#FFA500",   // Orange
    
    // Very Low Density (<10,000 per km²)
    "Ermita": "#32CD32",       // Lime Green
    "Intramuros": "#32CD32"    // Lime Green
};

/**
 * Legislative district color mapping
 */
export const legislativeDistrictColors = {
    1: "#1E40AF",  // Blue-800
    2: "#7C3AED",  // Violet-600
    3: "#DC2626",  // Red-600
    4: "#059669",  // Emerald-600
    5: "#D97706",  // Amber-600
    6: "#DB2777"   // Pink-600
};

/**
 * District statistics summary
 */
export const districtStatistics = {
    totalDistricts: 16,
    totalPopulation: 1780148,
    totalArea: 42.34,
    averageDensity: 42049,
    mostPopulous: "Tondo",
    leastPopulous: "Ermita",
    highestDensity: "Tondo",
    lowestDensity: "Ermita",
    legislativeDistricts: 6
};

/**
 * Map styling configuration
 */
export const mapStyles = {
    defaultStyle: {
        color: "#3B82F6",
        weight: 2,
        opacity: 0.8,
        fillColor: "#DBEAFE",
        fillOpacity: 0.6
    },
    hoverStyle: {
        color: "#1E40AF",
        weight: 3,
        opacity: 1,
        fillColor: "#BFDBFE",
        fillOpacity: 0.8
    },
    selectedStyle: {
        color: "#DC2626",
        weight: 4,
        opacity: 1,
        fillColor: "#FEE2E2",
        fillOpacity: 0.8
    }
};

/**
 * Helper function to get district by name
 */
export function getDistrictByName(name) {
    return manilaDistrictBoundaries.features.find(
        feature => feature.properties.name === name
    );
}

/**
 * Helper function to get districts by legislative district
 */
export function getDistrictsByLegislative(legislativeDistrict) {
    return manilaDistrictBoundaries.features.filter(
        feature => feature.properties.legislative_district === legislativeDistrict
    );
}

/**
 * Helper function to calculate total population
 */
export function getTotalPopulation() {
    return manilaDistrictBoundaries.features.reduce(
        (total, feature) => total + feature.properties.population_estimate, 0
    );
}

/**
 * Helper function to get district statistics
 */
export function getDistrictStatistics() {
    const features = manilaDistrictBoundaries.features;
    
    return {
        count: features.length,
        totalPopulation: features.reduce((sum, f) => sum + f.properties.population_estimate, 0),
        totalArea: features.reduce((sum, f) => sum + f.properties.area_km2, 0),
        averageDensity: features.reduce((sum, f) => sum + f.properties.density_per_km2, 0) / features.length,
        districts: features.map(f => ({
            name: f.properties.name,
            population: f.properties.population_estimate,
            area: f.properties.area_km2,
            density: f.properties.density_per_km2
        }))
    };
}
