<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ZoomService
{
    protected $baseUrl;
    protected $clientId;
    protected $clientSecret;

    public function __construct()
    {
        $this->baseUrl = config('services.zoom.api_base_url');
        $this->clientId = config('services.zoom.client_id');
        $this->clientSecret = config('services.zoom.client_secret');
    }

    public function getAccessToken(): ?string
    {
        return Cache::remember('zoom_access_token', now()->addMinutes(55), function () {
            $response = Http::asForm()->post($this->baseUrl . 'oauth/token', [
                'grant_type' => 'client_credentials',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
            ]);

            return $response->json('access_token');
        });
    }

    public function createMeeting(array $payload)
    {
        $token = $this->getAccessToken();
        if (!$token) {
            throw new \RuntimeException('Unable to obtain Zoom access token');
        }

        $response = Http::withToken($token)
            ->post($this->baseUrl . 'users/me/meetings', $payload);

        return $response->json();
    }
}
