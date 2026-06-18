<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Оформление заказа</h2>
    </x-slot>

    <div class="py-12 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
            <h3 class="font-semibold mb-3">Состав заказа</h3>
            <ul class="divide-y dark:divide-gray-700 mb-4">
                @foreach($items as $i)
                    <li class="py-2 flex justify-between">
                        <span>{{$i->good->name}} × {{$i->amount}}</span>
                        <span>{{number_format($i->amount * $i->good->price, 2, '.', ' ')}} ₽</span>
                    </li>
                @endforeach
            </ul>
            <div class="text-right text-xl font-bold mb-6">Итого: {{number_format($total, 2, '.', ' ')}} ₽</div>

            <form method="POST" action="{{route('checkout.store')}}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium">Способ получения</label>
                    <select name="takeVariant" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900">
                        <option value="selfcarry">Самовывоз</option>
                        <option value="delivery">Доставка</option>
                    </select>
                    @error('takeVariant') <p class="text-red-600 text-sm"> $message </p> @enderror
                </div>
                <button class="px-6 py-2 bg-indigo-600 text-white rounded">Перейти к оплате</button>
            </form>
        </div>
    </div>
</x-app-layout>
