<x-app-layout>
    <div class="p-6 max-w-3xl mx-auto">
        <h1 class="text-2xl mb-4">Заказ {{$order->orderID}}</h1>
        <p>Статус: <b>{{$order->status}}</b></p>
        <p>Способ: {{$order->takeVariant}}</p>
        <p>Оплата: {{$order->payment?->status ?? 'нет'}}</p>

        <h2 class="mt-4">Состав</h2>
        <ul>
            @foreach($order->items as $i)
                <li>{{$i->good->name}} × {{$i->amount}} = {{$i->amount*$i->price}} ₽</li>
            @endforeach
        </ul>
        <p class="mt-2">Итого: <b> $order->total  ₽</b></p>
    </div>
</x-app-layout>
