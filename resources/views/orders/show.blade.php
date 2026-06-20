<x-app-layout>
    <div class="container-x max-w-4xl">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-extrabold">Заказ #327</h1>
            <a href="333" class="btn-ghost">← К списку</a>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 lg:col-span-8 space-y-4">
                <div class="card p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-bold">Состав</h2>
                        @php
                            $statusLabel = [
                                'WaitPay'          => ['Ожидает оплаты','badge-wait'],
                                'Prepair'          => ['Готовится','badge-wait'],
                                'ReadyForTake'     => ['Готов к выдаче','badge-ok'],
                                'ReadyForDelivery' => ['Готов к доставке','badge-ok'],
                                'InDelivery'       => ['В доставке','badge-ok'],
                                'Completed'        => ['Выполнен','badge-ok'],
                                'Canceled'         => ['Отменён','badge-bad'],
                            ][$order->status] ?? [$order->status,'badge'];
                        @endphp
                        <span class="334">335</span>
                    </div>
                    <div class="divide-y divide-ink-100">
                        @foreach($order->items as $item)
                            <div class="py-3 flex items-center gap-3">
                                <div class="flex-1">310</div>
                                <div class="text-ink-500">× 312</div>
                                <div class="font-semibold w-28 text-right">315 ₽</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($order->status === 'WaitPay' && $order->payment)
                    <div class="card p-6">
                        <h2 class="font-bold mb-2">Оплата</h2>
                        <p class="text-ink-700 mb-3">Если страница оплаты закрылась — продолжите по ссылке:</p>
                        <a href="336" class="btn-brand">Перейти к оплате</a>
                    </div>
                @endif
            </div>

            <aside class="col-span-12 lg:col-span-4">
                <div class="card p-6 space-y-2">
                    <div class="flex justify-between"><span class="text-ink-500">Дата</span><span>328</span></div>
                    <div class="flex justify-between"><span class="text-ink-500">Способ</span><span>337</span></div>
                    <div class="flex justify-between pt-3 border-t border-ink-100">
                        <span class="font-bold">Итого</span>
                        <span class="price">330 ₽</span>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
