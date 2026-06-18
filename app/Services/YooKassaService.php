<?php

namespace App\Services;
use App\Models\order;
use YooKassa\Client;

class YooKassaService
{
    private Client $client;

    public function __construct() {
        $this->client = new Client();
        $this->client->setAuth(
            config('services.yookassa.shop_id'),
            config('services.yookassa.secret_key')
        );
    }

    public function createPayment(Order $order): array {
        $items = [];
        foreach ($order->items as $item) {
            $items[] = [
                'description' => mb_substr($item->good->name, 0, 128),
                'quantity' => $item->amount,
                'amount' => [
                    'currency' => 'RUB',
                    'value' => number_format($item->price, 2, '.', ''),
                ],
                'vat_code' => 1,
                'payment_subject' => 'commodity',
                'payment_mode' => 'full_payment',
            ];
        }

        $payment = $this->client->createPayment([
            'amount' => [
                'value' => number_format($order->total, 2, '.', ''),
                'currency' => 'RUB',
            ],
            'confirmation' => [
                'type' => 'redirect',
                'return_url' => route('orders.show', $order->orderID),
            ],
            'capture' => true,
            'description' => 'Заказ '. $order->orderID,
            'metadata' => ['orderID' => $order->orderID],
            'receipt' => [
                'customer' => [
                    'email' => $order->user->email,
                ],
            ],
        ], uniqid('', true));

        return [
            'id' => $payment->getId(),
            'status' => $payment->getStatus(),
            'url' => $payment->getConfirmation()->getConfirmationUrl(),
        ];
    }

    public function getPaymentInfo(string $paymentId) {
        return $this->client->getPaymentInfo($paymentId);
    }
}
