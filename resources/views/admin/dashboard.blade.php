<x-admin-layout title="Сводка">
    @php
        $cards = [
            ['Заказы',         \App\Models\order::count(),       'admin.orders.index'],
            ['Товары',         \App\Models\good::count(),        'admin.goods.index'],
            ['Категории',      \App\Models\category::count(),    'admin.categories.index'],
            ['Производители',  \App\Models\manufacture::count(), 'admin.manufactures.index'],
        ];
        $latestOrders = \App\Models\order::with('user', 'items')->orderByDesc('createdAt')->limit(8)->get();
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @foreach($cards as [$label, $value, $route])
            <a href="<?php echo e(route($route)); ?>" class="card card-hover p-5">
                <div class="text-sm text-ink-500"><?php echo e($label); ?></div>
                <div class="text-3xl font-extrabold mt-2"><?php echo e($value); ?></div>
            </a>
        @endforeach
    </div>

    @if($latestOrders->count())
        <div class="card mt-6 overflow-hidden">
            <div class="px-6 py-4 border-b border-ink-100 font-bold">Последние заказы</div>
            <table class="w-full text-sm">
                <thead class="bg-ink-50 text-left">
                <tr><th class="px-4 py-3">#</th><th class="px-4 py-3">Покупатель</th><th class="px-4 py-3">Сумма</th><th class="px-4 py-3">Статус</th></tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                @foreach($latestOrders as $o)
                    <tr>
                        <td class="px-4 py-3">
                            <a href="<?php echo e(route('admin.orders.show', $o)); ?>" class="text-brand font-semibold">#<?php echo e($o->orderID); ?></a>
                        </td>
                        <td class="px-4 py-3"><?php echo e($o->user?->surname); ?> <?php echo e($o->user?->name); ?></td>
                        <td class="px-4 py-3"><?php echo e(number_format($o->total, 2, '.', ' ')); ?> ₽</td>
                        <td class="px-4 py-3"><span class="badge bg-ink-100"><?php echo e($o->statusLabel()); ?></span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin-layout>
