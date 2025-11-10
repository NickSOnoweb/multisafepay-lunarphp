<?php

namespace App\Lunar\Payments\MultiSafePay\Actions;

use Illuminate\Http\Request;
use Lunar\Models\Order;

class WebhookHandler
{
    public function __invoke(Request $request)
    {
        $payload = $request->all();
        $orderId = $payload['order_id'] ?? null;
        $status = $payload['status'] ?? null;

        if (! $orderId) {
            return response()->json(['error' => 'No order ID'], 400);
        }

        $order = Order::find($orderId);
        if (! $order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        if ($status === 'completed') {
            $order->update(['status' => 'paid']);
        }

        if ($status === 'declined') {
            $order->update(['status' => 'failed']);
        }

        return response()->json(['success' => true]);
    }
}
