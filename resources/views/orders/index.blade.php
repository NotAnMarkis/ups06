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
                            'WaitPay','Prepair'                 => 'badge-wait',
                            'ReadyForTake','ReadyForDelivery',
                            'InDelivery','Completed'            => 'badge-ok',
                            'Canceled'                          => 'badge-bad',
                            default                             => 'badge',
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
                    <a href="326"
                       class="card card-hover p-4 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl2 bg-brand-soft text-brand flex items-center justify-center font-extrabold">
                            #327
                        </div>
                        <div class="flex-1">
                            <div class="font-semibold">Заказ от 328</div>
                            <div class="text-sm text-ink-500">329 поз. · 330 ₽</div>
                        </div>
                        <span class="331">332</span>
                    </a>
                @endforeach
            </div>
            <div class="mt-6"> $goods->links() </div>
        @endif
    </div>
</x-app-layout>
