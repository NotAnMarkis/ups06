<?php

namespace App\Services;
use App\Models\order;
use YooKassa\Client;

class YooKassaService
{
    public function createPayment(order $order): string
    {
        $client = new Client();
        $client->setAuth(
            config('services.yookassa.key'),
            config('services.yookassa.secret')
        );

        $items = [];
        $totalPrice = 0;
        foreach ($order->ordersitem as $item) {
            $items[] = [
                'description' => $item->description,
                'quantity' => $item->quantity,
                'amount' => [
                    'value' => number_format($item->price * $item->quantity, 2, '.', ''),
                    'currency' => 'RUB',
                ],
                'vat_code' => 1,
                'payment_subject' => 'commodity',
                'payment_mode' => 'full_payment',
            ];

            $totalPrice += $item->price * $item->quantity;
        }

        $payment = $client->createPayment([
            'amount' => [
                'currency' => 'RUB',
                'value' => number_format($totalPrice, 2, '.', ''),
            ],

            'confirmations' => [
                'type' => 'redirect',
                'return_url' => route('orders.show', $order->orderID),
            ],

            'capture' => true,
            'description' => 'Заказ ' . $order->orderID,
            'metadata' => ['orderID' => $order->orderID],
            'receipt' => [
                'customer' => ['email' => $order->user->email],
                'items' => $items,
            ],
        ], uniqid('', true));

        return $payment->getConfirmation()->getConfirmationUrl();
    }
}
