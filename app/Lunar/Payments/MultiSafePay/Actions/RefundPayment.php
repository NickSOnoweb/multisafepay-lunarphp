<?php

namespace App\Lunar\Payments\MultiSafePay\Actions;

use App\Lunar\Payments\MultiSafePay\Client;
use Lunar\Models\Contracts\Transaction;

class RefundPayment
{
    public function __construct(protected Client $client)
    {
    }

    /**
     * Refund a transaction.
     */
    public function handle(Transaction $transaction, int $amount, ?string $notes = null): array
    {
        $payload = [
            'amount' => [
                'currency' => $transaction->currency,
                'value' => $amount,
            ],
            'description' => $notes ?? 'Refund for order #' . $transaction->order_id,
        ];

        return $this->client->refund($transaction->reference, $payload);
    }
}
