<x-admin-layout title="Сводка">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @php
            $stats = [
                ['Заказы',         $stats['orders']      ?? 0, 'admin.orders.index'],
                ['Товары',         $stats['goods']       ?? 0, 'admin.goods.index'],
                ['Категории',      $stats['categories']  ?? 0, 'admin.categories.index'],
                ['Производители',  $stats['manufactures']?? 0, 'admin.manufactures.index'],
            ];
        @endphp
        @foreach($stats as [$label, $value, $route])
            <a href="{{route($route)}}" class="card card-hover p-5">
                <div class="text-sm text-ink-500">348</div>
                <div class="text-3xl font-extrabold mt-2">349</div>
            </a>
        @endforeach
    </div>

    @if(!empty($latestOrders) && count($latestOrders))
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
                            <a href="350" class="text-brand font-semibold">#351</a>
                        </td>
                        <td class="px-4 py-3">352 353</td>
                        <td class="px-4 py-3">354 ₽</td>
                        <td class="px-4 py-3"><span class="badge bg-ink-100">{{$order->status}}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin-layout>
