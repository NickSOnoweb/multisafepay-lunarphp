<?php

namespace App\Lunar\Payments\MultiSafePay;

use Lunar\Base\PaymentTypeInterface;
use Lunar\Base\DataTransferObjects\PaymentAuthorize;
use Lunar\Base\DataTransferObjects\PaymentCapture;
use Lunar\Base\DataTransferObjects\PaymentRefund;
use Lunar\Models\Contracts\Cart;
use Lunar\Models\Contracts\Order;
use Lunar\Models\Contracts\Transaction;
use App\Lunar\Payments\MultiSafePay\Actions\CreatePayment;
use App\Lunar\Payments\MultiSafePay\Actions\CapturePayment;
use App\Lunar\Payments\MultiSafePay\Actions\RefundPayment;

class MultiSafePayDriver implements PaymentTypeInterface
{
    protected ?Cart $cart = null;
    protected ?Order $order = null;
    protected array $data = [];
    protected array $config = [];

    protected Client $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    public function cart(Cart $cart): self
    {
        $this->cart = $cart;
        return $this;
    }

    public function order(Order $order): self
    {
        $this->order = $order;
        return $this;
    }

    public function withData(array $data): self
    {
        $this->data = $data;
        return $this;
    }

    public function setConfig(array $config): self
    {
        $this->config = $config;
        return $this;
    }

    /**
     * Authorize the payment — creates a MultiSafePay order and returns a redirect link.
     */
    public function authorize(): ?PaymentAuthorize
    {
        $action = app(CreatePayment::class);
        $response = $action->handle($this->order, $this->data['gateway'] ?? 'IDEAL');

        return new PaymentAuthorize(
            success: isset($response['data']['payment_url']),
            message: 'Payment created via MultiSafePay',
            orderId: $this->order->id,
            paymentType: 'multisafepay'
        );
    }

    /**
     * Capture a payment that was previously authorized.
     */
    public function capture(Transaction $transaction, $amount = 0): PaymentCapture
    {
        $action = app(CapturePayment::class);
        $action->handle($transaction);

        return new PaymentCapture(success: true, message: 'Payment captured successfully.');
    }


    /**
     * Refund a captured transaction.
     */
    public function refund(Transaction $transaction, int $amount, $notes = null): PaymentRefund
    {
        $action = app(RefundPayment::class);
        $action->handle($transaction, $amount, $notes);

        return new PaymentRefund(success: true, message: 'Refund processed successfully.');
    }
}
