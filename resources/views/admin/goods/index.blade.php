<x-admin-layout title="Товары">
    @php($hasCategories = \App\Models\category::exists())
    @php($hasManufactures = \App\Models\manufacture::exists())
    <div class="flex items-start justify-between gap-3 mb-4">
        <form method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{e(request('q'))}}" placeholder="Поиск..." class="field-input">
            <select name="category" class="field-input w-auto">
                <option value="">Все категории</option>
                @foreach($categories as $c)
                    <option value="{{e($c->categoryID)}}" @selected((string) request('category') === (string) $c->categoryID)>{{e($c->name)}}</option>
                @endforeach
            </select>
            <select name="manufacture" class="field-input w-auto">
                <option value="">Все производители</option>
                @foreach($manufactures as $m)
                    <option value="{{e($m->manufactureID)}}" @selected((string) request('manufacture') === (string) $m->manufactureID)>{{e($m->name)}}</option>
                @endforeach
            </select>
            <button class="btn-ghost">Найти</button>
            @if(request()->hasAny(['q', 'category', 'manufacture']))
                <a href="{{e(route('admin.goods.index'))}}" class="btn-ghost">Сбросить</a>
            @endif
        </form>
        @if($hasCategories && $hasManufactures)
            <a href="{{e(route('admin.goods.create'))}}" class="btn-brand whitespace-nowrap">+ Новый товар</a>
        @elseif(!$hasCategories)
            <span class="text-sm text-red-600">Создание товара недоступно: нет ни одной категории</span>
        @else
            <span class="text-sm text-red-600">Создание товара недоступно: нет ни одного производителя</span>
        @endif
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
            @forelse($goods as $good)
                <tr>
                    <td class="px-4 py-3">{{e($good->goodID)}}</td>
                    <td class="px-4 py-3">
                        @if($good->mainImage)
                            <img src="{{e(asset('storage/'.$good->mainImage))}}" class="w-12 h-12 object-contain rounded">
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium">
                        {{e($good->name)}}
                        @unless($good->onSale)<span class="badge-bad ml-1">не продаётся</span>@endunless
                    </td>
                    <td class="px-4 py-3">{{e($good->category?->name)}}</td>
                    <td class="px-4 py-3">{{e($good->manufacture?->name)}}</td>
                    <td class="px-4 py-3">{{e(number_format($good->price, 2, '.', ' '))}} ₽</td>
                    <td class="px-4 py-3">{{e($good->quantity)}}</td>
                    <td class="px-4 py-3 flex gap-2">
                        <a href="{{e(route('admin.goods.edit', $good))}}" class="btn-ghost px-3 py-1 text-sm">Изм.</a>
                        <form method="POST" action="{{e(route('admin.goods.destroy', $good))}}"
                              onsubmit="return confirm('Удалить?')">
                            @csrf @method('DELETE')
                            <button class="btn-danger px-3 py-1 text-sm">Удал.</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-4 py-6 text-center text-ink-500">Товары не найдены</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{$goods->links()}}</div>
</x-admin-layout>
