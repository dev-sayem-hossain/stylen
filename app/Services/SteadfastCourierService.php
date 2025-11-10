<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SteadfastCourierService
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $secretKey;

    public function __construct()
    {
        $this->apiKey = config('services.steadfast.api_key');
        $this->secretKey = config('services.steadfast.secret_key');
        $this->baseUrl = config('services.steadfast.base_url');
    }

    public function placeOrder(array $data)
    {
        $url = rtrim($this->baseUrl, '/') . '/create_order';
    
        $response = Http::withHeaders([
            'Api-Key' => $this->apiKey,
            'Secret-Key' => $this->secretKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->post($url, $data);
    
        return $response->json();
    }
    
    

    public function trackOrder(string $trackingNumber)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->get("{$this->baseUrl}/track-order/{$trackingNumber}");

            Log::info('Steadfast trackOrder response:', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return $response->json();

        } catch (\Exception $e) {
            Log::error('Steadfast trackOrder error: ' . $e->getMessage());
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }
}
