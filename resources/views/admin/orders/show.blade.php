<x-admin-layout title="Заказ #327">
    <a href="379" class="btn-ghost mb-4">← К списку</a>

    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12 lg:col-span-8 space-y-4">
            <div class="card p-6">
                <h2 class="font-bold mb-4">Состав</h2>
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

            <div class="card p-6">
                <h2 class="font-bold mb-4">Покупатель</h2>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-ink-500">ФИО:</span> 380 381 382</div>
                    <div><span class="text-ink-500">Логин:</span> 383</div>
                    <div><span class="text-ink-500">Телефон:</span> 384</div>
                    <div><span class="text-ink-500">Email:</span> 385</div>
                </div>
            </div>
        </div>

        <aside class="col-span-12 lg:col-span-4 space-y-4">
            <div class="card p-6 space-y-2">
                <div class="flex justify-between"><span class="text-ink-500">Дата</span><span>328</span></div>
                <div class="flex justify-between"><span class="text-ink-500">Способ</span><span>337</span></div>
                <div class="flex justify-between pt-3 border-t border-ink-100">
                    <span class="font-bold">Итого</span>
                    <span class="price">330 ₽</span>
                </div>
            </div>

            <form method="POST" action="386" class="card p-6 space-y-3">
                @csrf @method('PATCH')
                <label class="field-label">Изменить статус</label>
                <select name="status" class="field-input">
                    @foreach(['WaitPay','Prepair','ReadyForTake','ReadyForDelivery','InDelivery','Completed','Canceled'] as $s)
                        <option value="375" @selected($order->status===$s)>375</option>
                    @endforeach
                </select>
                <button class="btn-brand w-full">Сохранить</button>
            </form>
        </aside>
    </div>
</x-admin-layout>
