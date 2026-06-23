<x-admin-layout title="Заказы">
    @php $labels = \App\Models\order::STATUS_LABELS; @endphp
    <form method="GET" class="flex gap-2 mb-4">
        <select name="status" class="field-input w-auto">
            <option value="">Все статусы</option>
            @foreach(['WaitPay','Prepair','ReadyForTake','ReadyForDelivery','InDelivery','Completed','Canceled'] as $s)
                <option value="<?php echo e($s); ?>" @selected(request('status') === $s)><?php echo e($labels[$s] ?? $s); ?></option>
            @endforeach
        </select>
        <button class="btn-ghost">Фильтр</button>
    </form>

    <div class="card overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-ink-50 text-left">
            <tr>
                <th class="px-4 py-3 w-16">#</th>
                <th class="px-4 py-3">Покупатель</th>
                <th class="px-4 py-3">Дата</th>
                <th class="px-4 py-3">Сумма</th>
                <th class="px-4 py-3">Способ</th>
                <th class="px-4 py-3">Статус</th>
                <th class="px-4 py-3 w-24"></th>
            </tr>
            </thead>
            <tbody class="divide-y divide-ink-100">
            @foreach($orders as $o)
                <tr>
                    <td class="px-4 py-3 font-semibold">#<?php echo e($o->orderID); ?></td>
                    <td class="px-4 py-3"><?php echo e($o->user?->surname); ?> <?php echo e($o->user?->name); ?></td>
                    <td class="px-4 py-3"><?php echo e($o->createdAt?->format('d.m.Y H:i')); ?></td>
                    <td class="px-4 py-3"><?php echo e(number_format($o->total, 2, '.', ' ')); ?> ₽</td>
                    <td class="px-4 py-3"><?php echo e($o->takeVariant === 'delivery' ? 'Доставка' : 'Самовывоз'); ?></td>
                    <td class="px-4 py-3"><span class="badge bg-ink-100"><?php echo e($labels[$o->status] ?? $o->status); ?></span></td>
                    <td class="px-4 py-3">
                        <a href="<?php echo e(route('admin.orders.show', $o)); ?>" class="btn-ghost px-3 py-1 text-sm">Открыть</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?php echo $orders->links(); ?></div>
</x-admin-layout>
