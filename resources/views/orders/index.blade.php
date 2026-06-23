<x-app-layout>
    <div class="container-x max-w-5xl">
        <h1 class="text-2xl font-extrabold mb-6">Мои заказы</h1>

        @if($orders->isEmpty())
            <div class="card p-12 text-center text-ink-500">У вас пока нет заказов</div>
        @else
            <div class="space-y-3">
                @foreach($orders as $order)
                    @php
                        $statusClass = match($order->status) {
                            'WaitPay', 'Prepair'                 => 'badge-wait',
                            'ReadyForTake', 'ReadyForDelivery',
                            'InDelivery', 'Completed'            => 'badge-ok',
                            'Canceled'                           => 'badge-bad',
                            default                              => 'badge',
                        };
                        $statusLabel = [
                            'WaitPay'          => 'Ожидает оплаты',
                            'Prepair'          => 'Готовится',
                            'ReadyForTake'     => 'Готов к выдаче',
                            'ReadyForDelivery' => 'Готов к доставке',
                            'InDelivery'       => 'В доставке',
                            'Completed'        => 'Выполнен',
                            'Canceled'         => 'Отменён',
                        ][$order->status] ?? $order->status;
                    @endphp
                    <a href="<?php echo e(route('orders.show', $order->orderID)); ?>"
                       class="card card-hover p-4 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl2 bg-brand-soft text-brand flex items-center justify-center font-extrabold">
                            #<?php echo e($order->orderID); ?>
                        </div>
                        <div class="flex-1">
                            <div class="font-semibold">Заказ от <?php echo e($order->createdAt->format('d.m.Y H:i')); ?></div>
                            <div class="text-sm text-ink-500"><?php echo e($order->items->count()); ?> поз. · <?php echo e(number_format($order->total, 2, '.', ' ')); ?> ₽</div>
                        </div>
                        <span class="<?php echo e($statusClass); ?>"><?php echo e($statusLabel); ?></span>
                    </a>
                @endforeach
            </div>
            <div class="mt-6"><?php echo $orders->links(); ?></div>
        @endif
    </div>
</x-app-layout>
