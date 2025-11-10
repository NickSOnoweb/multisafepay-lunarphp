<?php

namespace App\Lunar\Payments\MultiSafePay\Actions;

use App\Lunar\Payments\MultiSafePay\Client;
use Lunar\Models\Contracts\Order;

class CreatePayment
{
    public function __construct(protected Client $client)
    {
    }

    /**
     * Create a MultiSafePay payment order.
     */
    public function handle(Order $order, string $gateway = 'IDEAL'): array
    {
        $payload = [
            'type' => 'redirect',
            'order_id' => (string) $order->id,
            'amount' => [
                'currency' => $order->currency_code,
                'value' => (int) ($order->total->value * 100),
            ],
            'gateway' => $gateway,
            'description' => 'Order #' . $order->id,
            'redirect_url' => route('checkout.success'),
            'cancel_url' => route('checkout.cancel'),
            'customer' => [
                'email' => $order->user?->email,
                'locale' => app()->getLocale(),
            ],
        ];

        return $this->client->createOrder($payload);
    }
}
