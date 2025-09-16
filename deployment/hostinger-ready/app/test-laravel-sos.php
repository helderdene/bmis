<?php

// Test script for Laravel SOS API endpoint
// Run with: php test-laravel-sos.php

echo "=== Laravel SOS API Test ===\n";

// Get CSRF token first
echo "1. Getting CSRF token...\n";
$baseUrl = 'http://localhost:8000'; // Adjust if your Laravel app runs on different port
$csrfUrl = $baseUrl . '/inhabitants/1649/verify'; // Use the verification page to get CSRF token

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $csrfUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_NOBODY, false);
$response = curl_exec($ch);

// Extract CSRF token from response
if (preg_match('/<meta name="csrf-token" content="([^"]+)"/', $response, $matches)) {
    $csrfToken = $matches[1];
    echo "CSRF Token: $csrfToken\n";
} else {
    echo "Failed to get CSRF token\n";
    exit(1);
}

// Extract cookies for session
$cookies = '';
if (preg_match_all('/Set-Cookie:\s*([^;]+)/i', $response, $matches)) {
    $cookies = implode('; ', $matches[1]);
    echo "Session Cookies: $cookies\n";
}

curl_close($ch);

echo "\n2. Testing SOS API endpoint...\n";

// Test data
$testData = [
    'resident_id' => 1649, // Use the same resident ID from the verification
    'latitude' => 14.5995,
    'longitude' => 121.0244,
    'verification_code' => '77ef0513cf400ac7' // Use the same verification code
];

// Send SOS request
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $baseUrl . '/emergency/sos');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_VERBOSE, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'X-CSRF-TOKEN: ' . $csrfToken,
    'Cookie: ' . $cookies,
    'Accept: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Status: $httpCode\n";
if ($error) {
    echo "cURL Error: $error\n";
}

echo "Response:\n";
echo $response . "\n";

if ($httpCode === 200) {
    $data = json_decode($response, true);
    if ($data && isset($data['success']) && $data['success']) {
        echo "\n✅ SUCCESS: SOS Alert sent successfully!\n";
        if (isset($data['incident_id'])) {
            echo "Incident ID: " . $data['incident_id'] . "\n";
        }
    } else {
        echo "\n⚠️  PARTIAL SUCCESS: Request processed but may have issues\n";
    }
} else {
    echo "\n❌ FAILED: HTTP $httpCode\n";
}

echo "\n=== Test Complete ===\n";
