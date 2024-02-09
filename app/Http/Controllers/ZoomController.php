<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ZoomController extends Controller
{


    private $zoomClientId;
    private $zoomClientSecret;
    private $zoomRedirectUri;
    private $zoomApiBaseUrl;

    public function __construct()
    {
        $this->zoomClientId = config('services.zoom.client_id');
        $this->zoomClientSecret = config('services.zoom.client_secret');
        $this->zoomRedirectUri = config('services.zoom.redirect_uri');
        $this->zoomApiBaseUrl = config('services.zoom.api_base_url');
    }
    public function createZoomMeeting()
    {
        $accessToken = $this->getZoomAccessToken();

        // Make sure to handle errors or missing access token

        // Create Zoom meeting
        $response = Http::withToken($accessToken)->post(
            $this->zoomApiBaseUrl . 'users/me/meetings',
            $this->getZoomMeetingPayload()
        );

        // Handle response and extract Zoom meeting details
        $zoomMeetingDetails = $response->json();

        // For simplicity, return the details (you would typically store them in the database)
        return $zoomMeetingDetails;
    }
    private function getZoomAccessToken()
    {
        // Implement logic to obtain and refresh the Zoom access token
        // You might use Laravel's Cache or any other mechanism to store and retrieve the token

        // Example:
        $token = cache()->remember('zoom_access_token', now()->addMinutes(55), function () {
            $response = Http::asForm()->post($this->zoomApiBaseUrl . 'oauth/token', [
                'grant_type' => 'client_credentials',
                'client_id' => $this->zoomClientId,
                'client_secret' => $this->zoomClientSecret,
            ]);
            
            
            return $response->json('access_token');
        });

        return $token;
    }

    private function getZoomMeetingPayload()
    {
        return [
            'topic' => 'Therapy Session', // Adjust as needed
            'type' => 2, // Scheduled meeting
            'start_time' => now()->addMinutes(10)->toDateTimeString(), // Adjust as needed
            'duration' => 30, // Duration in minutes
            // Add other necessary parameters based on your requirements
        ];
    }


}
