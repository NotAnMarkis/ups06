<x-admin-layout title="Категории">
    <x-slot name="header"><h2 class="font-semibold text-xl">Товары</h2></x-slot>
    <div class="py-12 max-w-6xl mx-auto px-4">
        @if(session('ok'))<div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{session('ok')}}</div>@endif
        <a href="{{route('admin.goods.create')}}" class="inline-block mb-4 px-4 py-2 bg-indigo-600 text-white rounded">Добавить</a>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700 text-left text-sm">
                <tr><th class="p-3">ID</th><th class="p-3">Название</th><th class="p-3">Категория</th><th class="p-3">Производитель</th><th class="p-3">Цена</th><th class="p-3">Остаток</th><th class="p-3">В продаже</th><th class="p-3"></th></tr>
                </thead>
                <tbody>
                @foreach($goods as $g)
                    <tr class="border-t dark:border-gray-700">
                        <td class="p-3">{{$g->goodID}}</td>
                        <td class="p-3">{{$g->name}}</td>
                        <td class="p-3">{{optional($g->category)->name}}</td>
                        <td class="p-3">{{optional($g->manufacture)->name}}</td>
                        <td class="p-3">{{number_format($g->price, 2, '.', ' ')}} ₽</td>
                        <td class="p-3">{{$g->quantity}}</td>
                        <td class="p-3">{{$g->onSale ? 'Да' : 'Нет'}}</td>
                        <td class="p-3 text-right space-x-2">
                            <a href="{{route('admin.goods.edit', $g)}}" class="text-indigo-600">Изм.</a>
                            <form method="POST" action="{{route('admin.goods.destroy', $g)}}" class="inline" onsubmit="return confirm('Удалить?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{$goods->links()}}</div>
    </div>
</x-admin-layout>
