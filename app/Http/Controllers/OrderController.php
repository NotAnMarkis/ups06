<?php

namespace App\Http\Controllers;

use App\Models\order;
use App\Services\YooKassaService;

class OrderController extends Controller
{
    public function index() {
        $orders = order::with('items.goods', 'payment')
            ->where('userID', auth()->id())
            ->orderByDesc('createdAt')
            ->paginate(20);
        return view('orders.index', compact('orders'));
    }

    public function show(order $order) {
        abort_unless($order->userID === auth()->id(), 403);
        $order->load('items.goods', 'payment', 'user');

        $payUrl = null;
        if ($order->status === 'WaitPay' && $order->payment) {
            try {
                $info = app(YooKassaService::class)->getPaymentInfo($order->payment->yookassaPaymentID);
                $confirmation = $info->getConfirmation();
                $payUrl = ($confirmation && method_exists($confirmation, 'getConfirmationUrl'))
                    ? $confirmation->getConfirmationUrl()
                    : null;
            } catch (\Throwable $e) {
                $payUrl = null;
            }
        }

        return view('orders.show', compact('order', 'payUrl'));
    }
}
