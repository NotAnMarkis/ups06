<x-admin-layout title="Категории">
    <x-slot name="header"><h2 class="font-semibold text-xl">Заказы</h2></x-slot>
    <div class="py-12 max-w-6xl mx-auto px-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700 text-left text-sm">
                <tr><th class="p-3">№</th><th class="p-3">Клиент</th><th class="p-3">Сумма</th><th class="p-3">Статус</th><th class="p-3">Оплата</th><th class="p-3"></th></tr>
                </thead>
                <tbody>
                @foreach($orders as $o)
                    <tr class="border-t dark:border-gray-700">
                        <td class="p-3">#{{$o->orderID}}</td>
                        <td class="p-3">{{optional($o->user)->name}} {{optional($o->user)->surname}}</td>
                        <td class="p-3">{{number_format($o->total, 2, '.', ' ')}} ₽</td>
                        <td class="p-3">{{$o->status}}</td>
                        <td class="p-3">{{optional($o->payment)->status ?? '—'}}</td>
                        <td class="p-3"><a href="{{route('admin.orders.show', $o->orderID)}}" class="text-indigo-600">Открыть</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{$orders->links()}}</div>
    </div>
</x-admin-layout>
