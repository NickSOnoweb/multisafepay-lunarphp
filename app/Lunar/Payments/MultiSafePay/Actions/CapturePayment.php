<?php

namespace App\Lunar\Payments\MultiSafePay\Actions;

use App\Lunar\Payments\MultiSafePay\Client;
use Lunar\Models\Contracts\Transaction;

class CapturePayment
{
    public function __construct(protected Client $client)
    {
    }

    /**
     * Capture an existing MultiSafePay order.
     */
    public function handle(Transaction $transaction): array
    {
        return $this->client->capture($transaction->reference);
    }
}
