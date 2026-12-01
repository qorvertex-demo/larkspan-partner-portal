<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use RuntimeException;

/**
 * The 2023 order-service's REST API. Partner orders are placed here so prices,
 * stock reservation and payment all happen the same way as on the storefront.
 */
class OrderServiceClient
{
    private Client $http;

    public function __construct()
    {
        $this->http = new Client([
            'base_uri' => config('services.order_service.url'),
            'timeout' => config('services.order_service.timeout'),
            'headers' => ['Accept' => 'application/json'],
        ]);
    }

    /** @return array<string, mixed> the order as order-service returns it */
    public function place(array $payload): array
    {
        try {
            $response = $this->http->post('/api/orders', ['json' => $payload]);
        } catch (ClientException $e) {
            throw new RuntimeException('order-service refused the order: ' . $e->getResponse()->getBody(), 0, $e);
        }

        return json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
    }

    public function cancel(string $orderNumber): bool
    {
        try {
            $this->http->post("/api/orders/{$orderNumber}/cancel");
            return true;
        } catch (ClientException $e) {
            if ($e->getResponse()->getStatusCode() === 409) {
                return false; // already paid or shipped
            }
            throw $e;
        }
    }
}
