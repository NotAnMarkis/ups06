<x-admin-layout title="Заказы">
    <form method="GET" class="flex gap-2 mb-4">
        <select name="status" class="field-input w-auto">
            <option value="">Все статусы</option>
            @foreach(['WaitPay','Prepair','ReadyForTake','ReadyForDelivery','InDelivery','Completed','Canceled'] as $s)
                <option value="375" @selected(request('status')===$s)>375</option>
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
                    <td class="px-4 py-3 font-semibold">#351</td>
                    <td class="px-4 py-3">352 353</td>
                    <td class="px-4 py-3">376</td>
                    <td class="px-4 py-3">354 ₽</td>
                    <td class="px-4 py-3">377</td>
                    <td class="px-4 py-3"><span class="badge bg-ink-100">{{$order->status}}</span></td>
                    <td class="px-4 py-3">
                        <a href="350" class="btn-ghost px-3 py-1 text-sm">Открыть</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">378</div>
</x-admin-layout>
