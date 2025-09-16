<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Inhabitant;

class EmergencyController extends Controller
{
    /**
     * Send emergency SOS alert to Nowforce API
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function sendSOS(Request $request): JsonResponse
    {
        try {
            // Validate the request
            $validated = $request->validate([
                'resident_id' => 'required|integer|exists:inhabitants,id',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'verification_code' => 'required|string'
            ]);

            // Get resident information
            $resident = Inhabitant::with('barangay')->findOrFail($validated['resident_id']);

            // Split resident name
            $nameParts = explode(' ', $resident->full_name);
            $firstName = $nameParts[0] ?? '';
            $lastName = implode(' ', array_slice($nameParts, 1)) ?: '';

            // Use provided coordinates or fallback to Manila center
            $latitude = $validated['latitude'] ?? 14.5995;
            $longitude = $validated['longitude'] ?? 121.0244;

            // Prepare Nowforce API payload
            $payload = [
                "IncidentDetailsSection" => [
                    "IncidentDetailsData" => [
                        "Longtitude" => (float) $longitude,
                        "Latitude" => (float) $latitude,
                        "IncidentKindName" => "SOS"
                    ]
                ],
                "ContactPersonsSection" => [
                    "ContactPersonRequestItems" => [
                        [
                            "ContactKindID" => 6,
                            "MobileUserID" => 0,
                            "Email" => "",
                            "AreaCode" => null,
                            "PhoneNumber" => "",
                            "FirstName" => $firstName,
                            "LastName" => $lastName,
                            "Description" => sprintf(
                                "Emergency SOS from Barangay %s resident. Address: %s. Verification Code: %s",
                                $resident->barangay?->name ?? 'Unknown',
                                $resident->address,
                                $validated['verification_code']
                            ),
                            "Link" => null
                        ]
                    ]
                ]
            ];

            Log::info('Sending SOS Alert to Nowforce API', [
                'resident_id' => $resident->id,
                'resident_name' => $resident->full_name,
                'payload' => $payload
            ]);

            // Send to Nowforce API
            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Authorization' => '5850c6df-037a-4562-9c5e-0db751e8d694'
                ])
                ->post('http://lb.nowforce.com/api/en-US/incident/Upsert/json/3903/3903', $payload);

            if ($response->successful()) {
                $responseData = $response->json();
                
                Log::info('SOS Alert sent successfully', [
                    'resident_id' => $resident->id,
                    'incident_id' => $responseData['IncidentID'] ?? null,
                    'response_data' => $responseData
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Emergency alert sent successfully',
                    'resident' => [
                        'name' => $resident->full_name,
                        'address' => $resident->address,
                        'barangay' => $resident->barangay?->name ?? 'Unknown'
                    ],
                    'incident_id' => $responseData['IncidentID'] ?? null,
                    'location' => [
                        'latitude' => $latitude,
                        'longitude' => $longitude
                    ]
                ]);
            } else {
                Log::error('Nowforce API error', [
                    'resident_id' => $resident->id,
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Emergency alert failed to send, but local protocols activated',
                    'error' => 'API returned status: ' . $response->status(),
                    'resident' => [
                        'name' => $resident->full_name,
                        'address' => $resident->address,
                        'barangay' => $resident->barangay?->name ?? 'Unknown'
                    ]
                ], 500);
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('SOS request validation failed', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Invalid request data',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('SOS request failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Emergency alert system error, but local protocols activated',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get emergency contact information for a resident
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getEmergencyInfo(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'resident_id' => 'required|integer|exists:inhabitants,id'
            ]);

            $resident = Inhabitant::with('barangay')->findOrFail($validated['resident_id']);

            return response()->json([
                'success' => true,
                'resident' => [
                    'id' => $resident->id,
                    'name' => $resident->full_name,
                    'address' => $resident->address,
                    'barangay' => $resident->barangay?->name ?? 'Unknown',
                    'age' => $resident->age,
                    'gender' => $resident->gender
                ],
                'emergency_contacts' => [
                    'barangay_office' => 'Contact your local Barangay office',
                    'emergency_hotline' => '911',
                    'police' => '117',
                    'fire' => '116',
                    'medical' => '143'
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to get emergency info', [
                'error' => $e->getMessage(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to get emergency information',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
