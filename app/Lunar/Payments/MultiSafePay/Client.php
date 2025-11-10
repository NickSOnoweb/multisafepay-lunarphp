<?php

namespace App\Lunar\Payments\MultiSafePay;

use GuzzleHttp\Client as HttpClient;

class Client
{
    protected HttpClient $client;

    public function __construct()
    {
        $this->client = new HttpClient([
            'base_uri' => config('services.multisafepay.api_url'),
            'headers' => [
                'api_key' => config('services.multisafepay.api_key'),
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    protected function request(string $method, string $uri, array $body = []): array
    {
        $response = $this->client->request($method, $uri, ['json' => $body]);
        return json_decode($response->getBody()->getContents(), true);
    }

    public function createOrder(array $payload): array
    {
        return $this->request('POST', 'orders', $payload);
    }

    public function capture(string $orderId): array
    {
        return $this->request('POST', "orders/{$orderId}/capture");
    }

    public function refund(string $orderId, array $payload): array
    {
        return $this->request('POST', "orders/{$orderId}/refunds", $payload);
    }
}
