<x-app-layout>
    <div class="p-6 max-w-2xl mx-auto">
        <h1 class="text-2xl mb-4">Оформление заказа</h1>
        <form method="POST" action="{{route('checkout.store')}}">
            @csrf
            <label>Способ получения</label>
            <select name="takeVariant" required>
                <option value="selfcarry">Самовывоз</option>
                <option value="delivery">Доставка</option>
            </select>

            <ul class="my-4">
                @foreach($items as $i)
                    <li>{{$i->good->name}} × {{$i->amount}} — {{$i->amount*$i->good->price}} ₽</li>
                @endforeach
            </ul>
            <p>Итого: <b> $total  ₽</b></p>

            <button class="btn">Перейти к оплате</button>
        </form>
    </div>
</x-app-layout>
