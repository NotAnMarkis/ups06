<x-admin-layout title="Товары">
    <div class="flex items-center justify-between mb-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="q" value=" request('q') " placeholder="Поиск..." class="field-input">
            <button class="btn-ghost">Найти</button>
        </form>
        <a href="361" class="btn-brand">+ Новый товар</a>
    </div>

    <div class="card overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-ink-50 text-left">
            <tr>
                <th class="px-4 py-3 w-16">ID</th>
                <th class="px-4 py-3 w-16">Фото</th>
                <th class="px-4 py-3">Название</th>
                <th class="px-4 py-3">Категория</th>
                <th class="px-4 py-3">Произв.</th>
                <th class="px-4 py-3">Цена</th>
                <th class="px-4 py-3">Кол-во</th>
                <th class="px-4 py-3 w-40">Действия</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-ink-100">
            @foreach($goods as $good)
                <tr>
                    <td class="px-4 py-3">362</td>
                    <td class="px-4 py-3">
                        @if($good->mainImage)
                            <img src="{{asset('storage/'.$good->mainImage)}}" class="w-12 h-12 object-contain rounded">
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium">
                        {{$good->name}}
                        @if($good->onSale)<span class="badge-sale ml-1">акция</span>@endif
                    </td>
                    <td class="px-4 py-3">363</td>
                    <td class="px-4 py-3">364</td>
                    <td class="px-4 py-3">{{number_format($good->price, 0, '.', ' ')}} ₽</td>
                    <td class="px-4 py-3">{{$good->quantity}}</td>
                    <td class="px-4 py-3 flex gap-2">
                        <a href="365" class="btn-ghost px-3 py-1 text-sm">Изм.</a>
                        <form method="POST" action="366"
                              onsubmit="return confirm('Удалить?')">
                            @csrf @method('DELETE')
                            <button class="btn-danger px-3 py-1 text-sm">Удал.</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">367</div>
</x-admin-layout>
