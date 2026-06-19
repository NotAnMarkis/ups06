<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Корзина</h2>
    </x-slot>

    <container-x class="py-12 max-w-5xl mx-auto sm:px-6 lg:px-8">
        @if(session('ok'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{session('ok')}}</div>
        @endif

        @if($items->isEmpty())
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow text-center">
                Корзина пуста. <a href="{{route('catalog.index')}}" class="text-indigo-600">В каталог</a>
            </div>
        @else
            <card class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-left text-sm">
                    <tr>
                        <th class="p-3">Товар</th>
                        <th class="p-3">Цена</th>
                        <th class="p-3">Количество</th>
                        <th class="p-3">Итого</th>
                        <th class="p-3"></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($items as $i)
                        <tr class="border-t dark:border-gray-700">
                            <td class="p-3">
                                <a href="{{route('catalog.show', $i->goodID)}}" class="text-indigo-600">{{$i->good->name}}</a>
                            </td>
                            <td class="p-3">{{number_format($i->good->price, 2, '.', ' ')}} ₽</td>
                            <td class="p-3">
                                <form method="POST" action="{{route('cart.update', $i->goodID)}}" class="flex gap-2">
                                    @csrf @method('PATCH')
                                    <input type="number" name="amount" value=" $i->amount " min="1" max="{{$i->good->quantity}}"
                                           class="w-20 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900">
                                    <button class="px-3 py-1 bg-gray-200 dark:bg-gray-700 rounded">OK</button>
                                </form>
                            </td>
                            <td class="p-3 font-semibold">{{number_format($i->amount * $i->good->price, 2, '.', ' ')}} ₽</td>
                            <td class="p-3">
                                <form method="POST" action="{{route('cart.destroy', $i->goodID)}}">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="p-4 flex justify-between items-center bg-gray-50 dark:bg-gray-700">
                    <div class="text-lg font-bold">Итого: {{number_format($total, 2, '.', ' ')}} ₽</div>
                    <a href="{{route('checkout.index')}}" class="px-6 py-2 bg-indigo-600 text-white rounded">Оформить заказ</a>
                </div>
            </card>
        @endif
    </container-x>
</x-app-layout>
