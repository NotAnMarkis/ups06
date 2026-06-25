<?php

namespace App\Console\Commands;

use App\Models\order;
use App\Services\YooKassaService;
use Illuminate\Console\Command;

class CheckPendingPayments extends Command
{
    protected $signature = 'payments:check-pending';

    protected $description = 'Проверяет оплату заказов в статусе WaitPay старше 5 минут и переводит оплаченные в Prepair';

    public function handle(): int
    {
        try {
            $yk = app(YooKassaService::class);
        } catch (\Throwable $e) {
            $this->error('Платёжная система не настроена: '.$e->getMessage());
            return self::FAILURE;
        }

        $orders = order::with('payment')
            ->where('status', 'WaitPay')
            ->whereHas('payment')
            ->where('createdAt', '<=', now()->subMinutes(5))
            ->get();

        if ($orders->isEmpty()) {
            $this->info('Нет заказов для проверки.');
            return self::SUCCESS;
        }

        foreach ($orders as $order) {
            try {
                $status = $yk->refreshOrderPaymentStatus($order);
                $this->info("Заказ #{$order->orderID}: статус оплаты — ".($status ?? 'неизвестен'));
            } catch (\Throwable $e) {
                $this->error("Заказ #{$order->orderID}: ошибка — ".$e->getMessage());
            }
        }

        return self::SUCCESS;
    }
}
