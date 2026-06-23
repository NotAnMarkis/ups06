<x-app-layout>
    <div class="container-x max-w-4xl">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-extrabold">Заказ #<?php echo e($order->orderID); ?></h1>
            <a href="<?php echo e(route('orders.index')); ?>" class="btn-ghost">← К списку</a>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 lg:col-span-8 space-y-4">
                <div class="card p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-bold">Состав</h2>
                        @php
                            $statusLabel = [
                                'WaitPay'          => ['Ожидает оплаты', 'badge-wait'],
                                'Prepair'          => ['Готовится', 'badge-wait'],
                                'ReadyForTake'     => ['Готов к выдаче', 'badge-ok'],
                                'ReadyForDelivery' => ['Готов к доставке', 'badge-ok'],
                                'InDelivery'       => ['В доставке', 'badge-ok'],
                                'Completed'        => ['Выполнен', 'badge-ok'],
                                'Canceled'         => ['Отменён', 'badge-bad'],
                            ][$order->status] ?? [$order->status, 'badge'];
                        @endphp
                        <span class="<?php echo e($statusLabel[1]); ?>"><?php echo e($statusLabel[0]); ?></span>
                    </div>
                    <div class="divide-y divide-ink-100">
                        @foreach($order->items as $item)
                            <div class="py-3 flex items-center gap-3">
                                <div class="flex-1"><?php echo e($item->goods->name ?? 'Товар удалён'); ?></div>
                                <div class="text-ink-500">× <?php echo e($item->amount); ?></div>
                                <div class="font-semibold w-28 text-right"><?php echo e(number_format($item->price * $item->amount, 2, '.', ' ')); ?> ₽</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($order->status === 'WaitPay' && $payUrl)
                    <div class="card p-6">
                        <h2 class="font-bold mb-2">Оплата</h2>
                        <p class="text-ink-700 mb-3">Если страница оплаты закрылась — продолжите по ссылке:</p>
                        <a href="<?php echo e($payUrl); ?>" class="btn-brand">Перейти к оплате</a>
                    </div>
                @endif
            </div>

            <aside class="col-span-12 lg:col-span-4">
                <div class="card p-6 space-y-2">
                    <div class="flex justify-between"><span class="text-ink-500">Дата</span><span><?php echo e($order->createdAt->format('d.m.Y H:i')); ?></span></div>
                    <div class="flex justify-between"><span class="text-ink-500">Способ</span><span><?php echo e($order->takeVariant === 'delivery' ? 'Доставка' : 'Самовывоз'); ?></span></div>
                    <div class="flex justify-between pt-3 border-t border-ink-100">
                        <span class="font-bold">Итого</span>
                        <span class="price"><?php echo e(number_format($order->total, 2, '.', ' ')); ?> ₽</span>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
