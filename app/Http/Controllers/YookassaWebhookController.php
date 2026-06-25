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

        $status = $info->getStatus();

        DB::transaction(function () use ($info, $orderId, $notification, $status) {
            $payment = payment::where('orderID', $orderId)->firstOrFail();
            $order = order::with('items')->findOrFail($orderId);

            if ($notification instanceof NotificationCanceled || $status === 'canceled') {
                $payment->status = 'canceled';
                $payment->save();

                if ($order->status !== 'Canceled') {
                    $order->status = 'Canceled';
                    $order->save();

                    foreach ($order->items as $i) {
                        good::where('goodID', $i->goodID)->increment('quantity', $i->amount);
                    }
                }

                return;
            }

            if ($status === 'succeeded') {
                $payment->status = 'completed';
                $payment->save();

                if ($order->status === 'WaitPay') {
                    $order->status = 'Prepair';
                    $order->save();
                }

                return;
            }

            $payment->status = $status;
            $payment->save();
        });

        return response()->noContent();
    }
}
