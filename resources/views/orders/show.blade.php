<x-app-layout>
    <div class="container-x max-w-4xl"
         x-data="orderStatus({ url: '<?php echo e(route('orders.status', $order)); ?>', current: '<?php echo e($order->status); ?>', terminal: <?php echo in_array($order->status, ['Completed', 'Canceled'], true) ? 'true' : 'false'; ?> })"
         x-init="init()">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-extrabold">Заказ #<?php echo e($order->orderID); ?></h1>
            <a href="<?php echo e(route('orders.index')); ?>" class="btn-ghost">← К списку</a>
        </div>

        @php
            $labels = \App\Models\order::STATUS_LABELS;
            $flow = $order->stageFlow();
            $currentIndex = array_search($order->status, $flow, true);
            $isCompleted = $order->status === 'Completed';
        @endphp

        @if($order->status === 'Canceled')
            <div class="card p-4 mb-4 border-l-4 border-red-500 text-red-700 font-semibold">Заказ отменён</div>
        @else
            <div class="card p-6 mb-4">
                <div class="flex w-full">
                    @foreach($flow as $i => $st)
                        @php
                            if ($currentIndex === false) { $state = 'future'; }
                            elseif ($i < $currentIndex) { $state = 'done'; }
                            elseif ($i === $currentIndex) { $state = $isCompleted ? 'done' : 'current'; }
                            else { $state = 'future'; }

                            $circle = match($state) {
                                'done'    => 'bg-green-500 text-white',
                                'current' => 'bg-yellow-400 text-white',
                                default   => 'bg-ink-100 text-ink-500',
                            };
                            $labelCls = match($state) {
                                'done'    => 'text-green-600',
                                'current' => 'text-yellow-600 font-semibold',
                                default   => 'text-ink-500',
                            };
                        @endphp
                        <div class="flex-1 flex flex-col items-center relative">
                            @if($i > 0)
                                <div class="absolute top-4 right-1/2 w-full h-0.5 <?php echo e($i <= $currentIndex ? 'bg-green-500' : 'bg-ink-100'); ?>"></div>
                            @endif
                            <div class="relative z-10 w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold <?php echo e($circle); ?>"><?php echo e($i + 1); ?></div>
                            <div class="mt-2 text-xs text-center <?php echo e($labelCls); ?>"><?php echo e($labels[$st] ?? $st); ?></div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 lg:col-span-8 space-y-4">
                <div class="card p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-bold">Состав</h2>
                        <span class="badge bg-ink-100"><?php echo e($order->statusLabel()); ?></span>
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

                @if($order->status === 'WaitPay')
                    <div class="card p-6 space-y-3">
                        <h2 class="font-bold">Оплата</h2>
                        @if($payUrl)
                            <p class="text-ink-700">Если страница оплаты закрылась — продолжите по ссылке:</p>
                            <a href="<?php echo e($payUrl); ?>" class="btn-brand">Перейти к оплате</a>
                        @endif
                        <div class="flex items-center gap-3">
                            <button type="button" class="btn-ghost" x-on:click="poll()" x-bind:disabled="checking">
                                <span x-show="!checking">Проверить платёж</span>
                                <span x-show="checking" x-cloak>Проверяем…</span>
                            </button>
                            <span class="text-xs text-ink-500">Статус обновляется автоматически</span>
                        </div>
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
