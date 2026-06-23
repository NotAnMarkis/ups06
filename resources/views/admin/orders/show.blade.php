<x-admin-layout :title="'Заказ #'.$order->orderID">
    <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn-ghost mb-4">← К списку</a>

    @php
        $next = $order->nextStatus();
    @endphp

    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12 lg:col-span-8 space-y-4">
            <div class="card p-6">
                <h2 class="font-bold mb-4">Состав</h2>
                <div class="divide-y divide-ink-100">
                    @foreach($order->items as $item)
                        <div class="py-3 flex items-center gap-3">
                            <div class="flex-1"><?php echo e($item->goods?->name); ?></div>
                            <div class="text-ink-500">× <?php echo e($item->amount); ?></div>
                            <div class="font-semibold w-28 text-right"><?php echo e(number_format($item->price * $item->amount, 2, '.', ' ')); ?> ₽</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card p-6">
                <h2 class="font-bold mb-4">Покупатель</h2>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-ink-500">ФИО:</span> <?php echo e($order->user?->surname); ?> <?php echo e($order->user?->name); ?> <?php echo e($order->user?->patronymic); ?></div>
                    <div><span class="text-ink-500">Логин:</span> <?php echo e($order->user?->login); ?></div>
                    <div><span class="text-ink-500">Телефон:</span> <?php echo e($order->user?->phone); ?></div>
                    <div><span class="text-ink-500">Email:</span> <?php echo e($order->user?->email); ?></div>
                    <div class="col-span-2"><span class="text-ink-500">Адрес:</span> <?php echo e($order->user?->address ?: '—'); ?></div>
                </div>
            </div>

            <div class="card p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold">Текущий статус</h2>
                    <span class="badge bg-ink-100"><?php echo e($order->statusLabel()); ?></span>
                </div>

                @if($order->status === 'Canceled')
                    <p class="text-red-600 font-semibold">Заказ отменён.</p>
                @elseif($order->status === 'Completed')
                    <p class="text-green-600 font-semibold">Заказ завершён.</p>
                @elseif($order->status === 'WaitPay')
                    <p class="text-ink-700">Ожидается оплата заказа. Проверьте поступление платежа.</p>
                    <div class="flex flex-wrap gap-2">
                        <form method="POST" action="<?php echo e(route('admin.orders.check-payment', $order)); ?>">
                            @csrf
                            <button class="btn-brand">Проверить платёж</button>
                        </form>
                        <form method="POST" action="<?php echo e(route('admin.orders.update', $order)); ?>">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="Prepair">
                            <button class="btn-ghost">Платёж проведён</button>
                        </form>
                    </div>
                @elseif($order->status === 'Prepair')
                    <p class="text-ink-700 font-semibold">Подготовьте следующие товары:</p>
                    <div class="space-y-3">
                        @foreach($order->items as $item)
                            <div class="flex items-center gap-3 border border-ink-100 rounded-xl2 p-2">
                                <img src="<?php echo e($item->goods?->mainImage ? asset('storage/'.$item->goods->mainImage) : 'https://placehold.co/64x64?text=%E2%80%94'); ?>" alt="" class="w-16 h-16 rounded-xl2 object-cover bg-ink-50">
                                <div class="flex-1">
                                    <div class="text-xs text-ink-500"><?php echo e($item->goods?->category?->name); ?></div>
                                    <div class="font-semibold"><?php echo e($item->goods?->name); ?></div>
                                    <div class="text-xs text-ink-500"><?php echo e($item->goods?->manufacture?->name); ?></div>
                                </div>
                                <div class="text-ink-500">× <?php echo e($item->amount); ?></div>
                            </div>
                        @endforeach
                    </div>
                    @if($next)
                        <form method="POST" action="<?php echo e(route('admin.orders.update', $order)); ?>">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="<?php echo e($next); ?>">
                            <button class="btn-brand">Далее</button>
                        </form>
                    @endif
                @elseif($order->status === 'ReadyForDelivery')
                    <p class="text-ink-700">Подготовьте заказ к доставке, упакуйте и надёжно всё зафиксируйте для доставки.</p>
                    <form method="POST" action="<?php echo e(route('admin.orders.update', $order)); ?>">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="InDelivery">
                        <button class="btn-brand">Далее</button>
                    </form>
                @elseif($order->status === 'ReadyForTake')
                    <p class="text-ink-700">Выдайте заказ клиенту.</p>
                    <form method="POST" action="<?php echo e(route('admin.orders.update', $order)); ?>">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="Completed">
                        <button class="btn-brand">Выдан</button>
                    </form>
                @elseif($order->status === 'InDelivery')
                    <p class="text-ink-700">Доставьте заказ до клиента.</p>
                    <div class="text-sm"><span class="text-ink-500">Адрес доставки:</span> <?php echo e($order->user?->address ?: '— адрес не указан'); ?></div>
                    @if($order->user?->address)
                        <iframe src="<?php echo e('https://yandex.ru/map-widget/v1/?text='.urlencode($order->user->address)); ?>" class="w-full h-64 rounded-xl2 border border-ink-100" loading="lazy"></iframe>
                    @endif
                    <form method="POST" action="<?php echo e(route('admin.orders.update', $order)); ?>">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="Completed">
                        <button class="btn-brand">Доставлен и выдан</button>
                    </form>
                @endif

                @if(!in_array($order->status, ['Completed', 'Canceled'], true))
                    <form method="POST" action="<?php echo e(route('admin.orders.update', $order)); ?>" onsubmit="return confirm('Отменить заказ?');" class="pt-3 border-t border-ink-100">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="Canceled">
                        <button class="btn-danger">Отменить заказ</button>
                    </form>
                @endif
            </div>
        </div>

        <aside class="col-span-12 lg:col-span-4 space-y-4">
            <div class="card p-6 space-y-2">
                <div class="flex justify-between"><span class="text-ink-500">Дата</span><span><?php echo e($order->createdAt?->format('d.m.Y H:i')); ?></span></div>
                <div class="flex justify-between"><span class="text-ink-500">Способ</span><span><?php echo e($order->takeVariant === 'delivery' ? 'Доставка' : 'Самовывоз'); ?></span></div>
                <div class="flex justify-between pt-3 border-t border-ink-100">
                    <span class="font-bold">Итого</span>
                    <span class="price"><?php echo e(number_format($order->total, 2, '.', ' ')); ?> ₽</span>
                </div>
            </div>
        </aside>
    </div>
</x-admin-layout>
