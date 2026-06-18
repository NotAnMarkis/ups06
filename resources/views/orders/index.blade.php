<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Мои заказы</h2>
    </x-slot>

    <div class="py-12 max-w-5xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700 text-left text-sm">
                <tr>
                    <th class="p-3">№</th>
                    <th class="p-3">Дата</th>
                    <th class="p-3">Сумма</th>
                    <th class="p-3">Статус</th>
                    <th class="p-3"></th>
                </tr>
                </thead>
                <tbody>
                @forelse($orders as $o)
                    <tr class="border-t dark:border-gray-700">
                        <td class="p-3"># {{$o->orderID}}</td>
                        <td class="p-3">{{$o->createdAt}}</td>
                        <td class="p-3">{{number_format($o->total, 2, '.', ' ')}} ₽</td>
                        <td class="p-3">{{$o->status}}</td>
                        <td class="p-3"><a href="{{route('orders.show', $o->orderID)}}" class="text-indigo-600">Подробнее</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-gray-500">Заказов пока нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{$orders->links()}}</div>
    </div>
</x-app-layout>
