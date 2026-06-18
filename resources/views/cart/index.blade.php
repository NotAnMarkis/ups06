<x-app-layout>
    <div class="p-6 max-w-4xl mx-auto">
        <h1 class="text-2xl mb-4">Корзина</h1>
        @if($items->isEmpty()) <p>Пусто</p>
        @else
            <table class="w-full">
                <thead><tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th>Сумма</th><th></th></tr></thead>
                <tbody>
                @foreach($items as $i)
                    <tr>
                        <td>{{$i->good->name}}</td>
                        <td>{{$i->good->price}} ₽</td>
                        <td>
                            <form method="POST" action=" route('cart.update',$i->goodID) ">
                                @csrf @method('PATCH')
                                <input type="number" name="amount" value=" $i->amount " min="1" max="99">
                                <button>OK</button>
                            </form>
                        </td>
                        <td>{{$i->amount * $i->good->price}} ₽</td>
                        <td>
                            <form method="POST" action=" route('cart.destroy',$i->goodID) ">
                                @csrf @method('DELETE')
                                <button>×</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <p class="mt-4 text-xl">Итого:  $total  ₽</p>
            <a href="{{route('checkout.index')}}" class="btn">Оформить</a>
        @endif
    </div>
</x-app-layout>
