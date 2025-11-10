<?php
namespace App\Services;


use Illuminate\Support\Facades\Mail;
use App\Mail\TrackingLinkMail;
use Illuminate\Support\Facades\Http;

class PathaoCourierService
{
    protected string $baseUrl;
    protected string $clientId;
    protected string $clientSecret;
    protected string $username;
    protected string $password;
    protected string $grantType;
    protected ?string $accessToken = null;

    public function __construct()
    {
        $this->baseUrl = config('services.pathao.base_url');
        $this->clientId = config('services.pathao.client_id');
        $this->clientSecret = config('services.pathao.client_secret');
        $this->username = config('services.pathao.username');
        $this->password = config('services.pathao.password');
        $this->grantType = config('services.pathao.grant_type');
    }

    protected function authenticate()
    {
        $response = Http::asForm()->post('https://api-hermes.pathao.com/aladdin/api/v1/issue-token', [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'grant_type' => $this->grantType,
            'username' => $this->username,
            'password' => $this->password,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $this->accessToken = $data['access_token'] ?? null;
            return $this->accessToken !== null;
        }

        return false;
    }

    /**
     * Place order & send tracking mail.
     * 
     * @param array $orderData
     * @param \App\Models\User $user
     * @return array
     */
    public function placeOrder(array $orderData, \App\Models\User $user = null)
    {
        if (!$this->authenticate()) {
            return [
                'status' => 'error',
                'message' => 'Authentication failed.',
            ];
        }
    
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->accessToken,
            'Accept' => 'application/json',
        ])->post($this->baseUrl . '/aladdin/api/v1/orders', $orderData);
    
        if ($user && $response->successful()) {
            $trackingLink = $response->json()['data']['tracking_link'] ?? null;
    
            if ($trackingLink) {
                try {
                    Mail::to($user->email)->send(new TrackingLinkMail($trackingLink, $orderData));
                } catch (\Exception $e) {
                    \Log::error('Tracking mail failed: ' . $e->getMessage());
                }
            }
        }
    
        return $response->json();
    }
    
    
}
