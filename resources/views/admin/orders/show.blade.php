<x-admin-layout :title="'Заказ #'.$order->orderID">
    <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn-ghost mb-4">← К списку</a>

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
                </div>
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

            <form method="POST" action="<?php echo e(route('admin.orders.update', $order)); ?>" class="card p-6 space-y-3">
                @csrf @method('PATCH')
                <label class="field-label">Изменить статус</label>
                <select name="status" class="field-input">
                    @foreach(['WaitPay','Prepair','ReadyForTake','ReadyForDelivery','InDelivery','Completed','Canceled'] as $s)
                        <option value="<?php echo e($s); ?>" @selected($order->status === $s)><?php echo e($s); ?></option>
                    @endforeach
                </select>
                <button class="btn-brand w-full">Сохранить</button>
            </form>
        </aside>
    </div>
</x-admin-layout>
