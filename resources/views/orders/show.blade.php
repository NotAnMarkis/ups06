<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Заказ {{$order->orderID}}</h2>
    </x-slot>

    <div class="py-12 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
            <div><b>Статус:</b> {{$order->status}}</div>
            <div><b>Способ получения:</b> {{$order->takeVariant === 'selfcarry' ? 'Самовывоз' : 'Доставка'}}</div>
            <div><b>Создан:</b> {{$order->createdAt}}</div>

            <h3 class="font-semibold mt-4">Товары</h3>
            <ul class="divide-y dark:divide-gray-700">
                @foreach($order->items as $i)
                    <li class="py-2 flex justify-between">
                        <span>{{$i->good->name}} × {{$i->amount}}</span>
                        <span>{{number_format($i->amount * $i->price, 2, '.', ' ')}} ₽</span>
                    </li>
                @endforeach
            </ul>
            <div class="text-right text-xl font-bold">Итого: {{number_format($order->total, 2, '.', ' ')}} ₽</div>

            @if($order->payment)
                <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-700 rounded">
                    <b>Платёж:</b> {{$order->payment->status}}  ({{$order->payment->yookassaPaymentID}})
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
