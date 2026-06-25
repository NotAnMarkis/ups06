<?php

namespace App\Services;

use App\Models\order;
use YooKassa\Client;

class YooKassaService
{
    private Client $client;

    public function __construct() {
        $shopId = config('services.yookassa.shop_id');
        $secretKey = config('services.yookassa.secret_key');

        if (blank($shopId) || blank($secretKey)) {
            abort(500, 'Платёжная система не настроена: задайте SHOP_ID и SECRET_SHOP_KEY в .env');
        }

        $this->client = new Client();
        $this->client->setAuth((string) $shopId, (string) $secretKey);
    }

    public function createPayment(order $order): array {
        $items = [];
        foreach ($order->items as $item) {
            $items[] = [
                'description' => mb_substr($item->goods->name, 0, 128),
                'quantity'    => $item->amount,
                'amount'      => [
                    'value'    => number_format($item->price, 2, '.', ''),
                    'currency' => 'RUB',
                ],
                'vat_code'        => 1,
                'payment_subject' => 'commodity',
                'payment_mode'    => 'full_payment',
            ];
        }

        $payment = $this->client->createPayment([
            'amount' => [
                'value'    => number_format($order->total, 2, '.', ''),
                'currency' => 'RUB',
            ],
            'confirmation' => [
                'type'       => 'redirect',
                'return_url' => route('orders.show', $order->orderID),
            ],
            'capture'     => true,
            'description' => 'Заказ #'.$order->orderID,
            'metadata'    => ['orderID' => $order->orderID],
            'receipt'     => [
                'customer' => ['email' => $order->user->email ?? 'no-reply@example.com'],
                'items'    => $items,
            ],
        ], uniqid('', true));

        return [
            'id'     => $payment->getId(),
            'status' => $payment->getStatus(),
            'url'    => $payment->getConfirmation()->getConfirmationUrl(),
        ];
    }

    /**
     * Синхронизирует статус платежа из ЮKassa. Если оплачено и заказ ещё ждёт
     * оплаты — переводит заказ в статус Prepair. Возвращает статус платежа из ЮKassa.
     */
    public function refreshOrderPaymentStatus(order $order): ?string {
        if (!$order->payment) {
            return null;
        }

        $info = $this->getPaymentInfo($order->payment->yookassaPaymentID);
        $status = $info->getStatus();

        if ($status === 'succeeded') {
            $order->payment->update(['status' => 'completed']);

            if ($order->status === 'WaitPay') {
                $order->update(['status' => 'Prepair']);
            }
        } elseif ($status === 'canceled') {
            $order->payment->update(['status' => 'canceled']);
        }

        return $status;
    }

    public function getPaymentInfo(string $paymentId) {
        return $this->client->getPaymentInfo($paymentId);
    }
}
