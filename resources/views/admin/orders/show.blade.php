<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Заказ {{$order->orderID}}</h2></x-slot>
    <div class="py-12 max-w-3xl mx-auto px-4 space-y-4">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
            <p><b>Клиент:</b> {{$order->user->surname}} {{$order->user->name}} ({{$order->user->email}})</p>
            <p><b>Способ:</b> {{$order->takeVariant}}</p>
            <p><b>Создан:</b> {{$order->createdAt}}</p>

            <h3 class="font-semibold mt-4">Товары</h3>
            <ul class="divide-y dark:divide-gray-700">
                @foreach($order->items as $i)
                    <li class="py-2 flex justify-between">
                        <span>{{$i->good->name}} × {{$i->amount}}</span>
                        <span>{{number_format($i->amount * $i->price, 2, '.', ' ')}} ₽</span>
                    </li>
                @endforeach
            </ul>
            <div class="text-right text-xl font-bold mt-2">Итого: {{number_format($order->total, 2, '.', ' ')}} ₽</div>
        </div>

        <form method="POST" action="{{route('admin.orders.update', $order->orderID)}}" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow flex gap-3 items-end">
            @csrf @method('PATCH')
            <div class="flex-1">
                <label class="block text-sm font-medium">Статус</label>
                <select name="status" class="mt-1 w-full rounded-md">
                    @foreach(['WaitPay','Prepair','ReadyForTake','ReadyForDelivery','InDelivery','Completed','Canceled'] as $st)
                        <option value="{{$st}}" @selected($order->status === $st)>{{$st}}</option>
                    @endforeach
                </select>
            </div>
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">Обновить</button>
        </form>
    </div>
</x-app-layout>
