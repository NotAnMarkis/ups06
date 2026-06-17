<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Каталог товаров
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Форма фильтров -->
            <form method="GET" action="{{route('catalog.index')}}" class="mb-6 bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <!-- Поиск -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Поиск</label>
                        <input type="text" name="search" value="{{request('search')}}"
                               placeholder="Название товара"
                               class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                    </div>

                    <!-- Категория -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Категория</label>
                        <select name="category" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                            <option value="">Все</option>
                            @foreach($categories as $cat)
                                <option value="{{$cat->categoryID}}">
                                    {{request('category') == $cat->categoryID ? 'selected' : '' >
                                    $cat->name}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Производитель -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Производитель</label>
                        <select name="manufacture" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                            <option value="">Все</option>
                            @foreach($manufactures as $man)
                                <option value="{{$man->manufactureI}}">
                                        {{request('manufacture') == $man->manufactureID ? 'selected' : '' >
                                $man->name}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Сортировка -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Сортировка</label>
                        <select name="sort" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                            <option value="newest"> {{request('sort', 'newest') == 'newest' ? 'selected' : ''}} >Новинки</option>
                            <option value="price_asc"> {{request('sort') == 'price_asc' ? 'selected' : ''}} >Цена: по возрастанию</option>
                            <option value="price_desc"> {{request('sort') == 'price_desc' ? 'selected' : ''}} >Цена: по убыванию</option>
                            <option value="name"> {{request('sort') == 'name' ? 'selected' : '' }} >По названию</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 flex gap-2">
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Применить
                    </button>
                    <a href="{{route('catalog.index')}}"
                       class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">
                        Сбросить
                    </a>
                </div>
            </form>

            <!-- Сетка товаров -->
            @if($goods->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($goods as $good)
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden flex flex-col">
                            <div class="p-4 flex flex-col flex-1">
                                <h3 class="font-semibold text-lg text-gray-900 dark:text-white mb-2">
                                    {{$good->name}}
                                </h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">
                                    {{$good->category?->name ?? '—'}}
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">
                                    {{$good->manufacture?->name ?? '—'}}
                                </p>
                                <p class="text-xl font-bold text-gray-900 dark:text-white mt-auto mb-4">
                                    {{number_format($good->price, 2, '.', ' ')}}  ₽
                                </p>
                                <a href="{{route('catalog.show', $good->goodID)}}"
                                   class="block w-full text-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                    Подробнее
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Пагинация (сохраняет активные фильтры в ссылках) -->
                <div class="mt-6">
                    {{$goods->appends(request()->query())->links()}}
                </div>
            @else
                <p class="text-center text-gray-500 dark:text-gray-400 py-12">
                    Товары не найдены. Попробуй изменить фильтры.
                </p>
            @endif

        </div>
    </div>
</x-app-layout>
