<?php

namespace App\Http\Controllers;

use App\Models\good;
use App\Models\order;
use App\Models\payment;
use App\Services\YooKassaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use YooKassa\Model\Notification\NotificationCanceled;
use YooKassa\Model\Notification\NotificationFactory;

class YookassaWebhookController
{
    public function handle(Request $request, YooKassaService $yk) {
        try {
            $factory = new NotificationFactory();
            $notification = $factory->factory($request->all());
        } catch (\Throwable $e) {
            return response()->json(['error' => 'bad payload'], 400);
        }

        $info = $yk->getPaymentInfo($notification->getObject()->getId());
        $orderId = $info->getMetadata()->offsetGet('orderID') ?? null;
        if (!$orderId) return response()->noContent();

        DB::transaction(function () use ($info, $orderId, $notification) {
            $payment = payment::where('orderID', $orderId)->firstOrFail();
            $payment->status = $info->getStatus();
            $payment->save();

            $order = order::with('items')->findOrFail($orderId);

            if ($notification instanceof NotificationCanceled) {
                $order->status = 'Canceled';
                $order->save();

                foreach ($order->items as $i) {
                    good::where('goodID', $i->goodID)->increment('quantity', $i->amount);
                }
            }
        });

        return response()->noContent();
    }
}
