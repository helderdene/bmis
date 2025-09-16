<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Carbon\Carbon;

class KMLService
{
    /**
     * Generate KML file for geographical data.
     *
     * @param Collection $data
     * @param array $options
     * @return string
     */
    public function generateKML(Collection $data, array $options = []): string
    {
        $title = $options['title'] ?? 'BMIS Report';
        $description = $options['description'] ?? 'Barangay Management Information System geographical data export';
        
        $kml = $this->getKMLHeader($title, $description);
        
        // Group data by type for better organization
        $households = $data->filter(fn($item) => isset($item['latitude']) && isset($item['longitude']));
        $points = $data->filter(fn($item) => isset($item['coordinates']));
        
        if ($households->isNotEmpty()) {
            $kml .= $this->generateHouseholdPlacemarks($households);
        }
        
        if ($points->isNotEmpty()) {
            $kml .= $this->generatePointPlacemarks($points);
        }
        
        $kml .= $this->getKMLFooter();
        
        return $kml;
    }

    /**
     * Generate KML for household locations.
     *
     * @param Collection $households
     * @return string
     */
    private function generateHouseholdPlacemarks(Collection $households): string
    {
        $kml = "\n    <Folder>\n";
        $kml .= "      <name>Households</name>\n";
        $kml .= "      <description>Household locations with member information</description>\n";
        
        foreach ($households as $household) {
            $name = $this->escapeXML($household['household_id'] ?? 'Unknown Household');
            $address = $this->escapeXML($household['address'] ?? 'No address provided');
            $memberCount = $household['member_count'] ?? 0;
            $headName = $this->escapeXML($household['head_name'] ?? 'Unknown');
            $barangay = $this->escapeXML($household['barangay_name'] ?? 'Unknown Barangay');
            
            // Generate description with household details
            $description = "<![CDATA[";
            $description .= "<h3>Household Information</h3>";
            $description .= "<p><strong>Household ID:</strong> {$name}</p>";
            $description .= "<p><strong>Address:</strong> {$address}</p>";
            $description .= "<p><strong>Barangay:</strong> {$barangay}</p>";
            $description .= "<p><strong>Head of Household:</strong> {$headName}</p>";
            $description .= "<p><strong>Number of Members:</strong> {$memberCount}</p>";
            
            if (isset($household['household_type'])) {
                $description .= "<p><strong>Type:</strong> " . $this->escapeXML($household['household_type']) . "</p>";
            }
            
            if (isset($household['income_bracket'])) {
                $description .= "<p><strong>Income Bracket:</strong> " . $this->escapeXML($household['income_bracket']) . "</p>";
            }
            
            $description .= "]]>";
            
            $kml .= "      <Placemark>\n";
            $kml .= "        <name>{$name}</name>\n";
            $kml .= "        <description>{$description}</description>\n";
            $kml .= "        <Style>\n";
            $kml .= "          <IconStyle>\n";
            $kml .= "            <Icon>\n";
            $kml .= "              <href>http://maps.google.com/mapfiles/kml/pushpin/blue-pushpin.png</href>\n";
            $kml .= "            </Icon>\n";
            $kml .= "          </IconStyle>\n";
            $kml .= "        </Style>\n";
            $kml .= "        <Point>\n";
            $kml .= "          <coordinates>{$household['longitude']},{$household['latitude']},0</coordinates>\n";
            $kml .= "        </Point>\n";
            $kml .= "      </Placemark>\n";
        }
        
        $kml .= "    </Folder>\n";
        
        return $kml;
    }

    /**
     * Generate KML for general point data.
     *
     * @param Collection $points
     * @return string
     */
    private function generatePointPlacemarks(Collection $points): string
    {
        $kml = "\n    <Folder>\n";
        $kml .= "      <name>Data Points</name>\n";
        $kml .= "      <description>Geographical data points</description>\n";
        
        foreach ($points as $point) {
            $coordinates = $point['coordinates'];
            $name = $this->escapeXML($point['name'] ?? 'Data Point');
            
            $kml .= "      <Placemark>\n";
            $kml .= "        <name>{$name}</name>\n";
            $kml .= "        <Point>\n";
            $kml .= "          <coordinates>{$coordinates}</coordinates>\n";
            $kml .= "        </Point>\n";
            $kml .= "      </Placemark>\n";
        }
        
        $kml .= "    </Folder>\n";
        
        return $kml;
    }

    /**
     * Get KML header with document info.
     *
     * @param string $title
     * @param string $description
     * @return string
     */
    private function getKMLHeader(string $title, string $description): string
    {
        $title = $this->escapeXML($title);
        $description = $this->escapeXML($description);
        $timestamp = Carbon::now()->toISOString();
        
        return <<<KML
<?xml version="1.0" encoding="UTF-8"?>
<kml xmlns="http://www.opengis.net/kml/2.2">
  <Document>
    <name>{$title}</name>
    <description>{$description}</description>
    <metadata>
      <generated_by>BMIS (Barangay Management Information System)</generated_by>
      <generated_at>{$timestamp}</generated_at>
      <coordinate_system>WGS84</coordinate_system>
    </metadata>
    <Style id="householdStyle">
      <IconStyle>
        <Icon>
          <href>http://maps.google.com/mapfiles/kml/pushpin/blue-pushpin.png</href>
        </Icon>
      </IconStyle>
    </Style>
    <Style id="dataPointStyle">
      <IconStyle>
        <Icon>
          <href>http://maps.google.com/mapfiles/kml/pushpin/red-pushpin.png</href>
        </Icon>
      </IconStyle>
    </Style>
KML;
    }

    /**
     * Get KML footer.
     *
     * @return string
     */
    private function getKMLFooter(): string
    {
        return "\n  </Document>\n</kml>";
    }

    /**
     * Escape XML special characters.
     *
     * @param string $text
     * @return string
     */
    private function escapeXML(string $text): string
    {
        return htmlspecialchars($text, ENT_XML1, 'UTF-8');
    }

    /**
     * Generate KML for inhabitants with household coordinates.
     *
     * @param Collection $inhabitants
     * @param array $options
     * @return string
     */
    public function generateInhabitantKML(Collection $inhabitants, array $options = []): string
    {
        $title = $options['title'] ?? 'Inhabitants Geographic Distribution';
        $description = $options['description'] ?? 'Geographic distribution of inhabitants by household location';
        
        $kml = $this->getKMLHeader($title, $description);
        
        // Group inhabitants by household for better visualization
        $grouped = $inhabitants->groupBy('household_id');
        
        $kml .= "\n    <Folder>\n";
        $kml .= "      <name>Inhabitants by Household</name>\n";
        $kml .= "      <description>Inhabitants grouped by household location</description>\n";
        
        foreach ($grouped as $householdId => $householdMembers) {
            $firstMember = $householdMembers->first();
            
            // Skip if no coordinates available
            if (!isset($firstMember['household_latitude']) || !isset($firstMember['household_longitude'])) {
                continue;
            }
            
            $householdName = $this->escapeXML($householdId ?: 'Unknown Household');
            $memberCount = $householdMembers->count();
            
            // Generate description with member details
            $description = "<![CDATA[";
            $description .= "<h3>Household: {$householdName}</h3>";
            $description .= "<p><strong>Number of Members:</strong> {$memberCount}</p>";
            $description .= "<h4>Members:</h4><ul>";
            
            foreach ($householdMembers as $member) {
                $name = $this->escapeXML($member['full_name'] ?? 'Unknown');
                $age = $member['age'] ?? 'Unknown';
                $gender = $this->escapeXML($member['gender'] ?? 'Unknown');
                $description .= "<li>{$name} (Age: {$age}, Gender: {$gender})</li>";
            }
            
            $description .= "</ul>]]>";
            
            $kml .= "      <Placemark>\n";
            $kml .= "        <name>{$householdName} ({$memberCount} members)</name>\n";
            $kml .= "        <description>{$description}</description>\n";
            $kml .= "        <styleUrl>#householdStyle</styleUrl>\n";
            $kml .= "        <Point>\n";
            $kml .= "          <coordinates>{$firstMember['household_longitude']},{$firstMember['household_latitude']},0</coordinates>\n";
            $kml .= "        </Point>\n";
            $kml .= "      </Placemark>\n";
        }
        
        $kml .= "    </Folder>\n";
        $kml .= $this->getKMLFooter();
        
        return $kml;
    }

    /**
     * Create KML file response for download.
     *
     * @param string $kmlContent
     * @param string $filename
     * @return \Illuminate\Http\Response
     */
    public function createKMLResponse(string $kmlContent, string $filename): \Illuminate\Http\Response
    {
        $filename = $filename . '.kml';
        
        return response($kmlContent, 200, [
            'Content-Type' => 'application/vnd.google-earth.kml+xml',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }
}
