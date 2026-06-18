<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{$good->name}}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{$good->name}}</h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">
                        {{optional($good->manufacture)->name}} · {{optional($good->category)->name}}
                    </p>
                </div>

                @if($good->mainImage)
                    <img src="{{asset('storage/'.$good->mainImage)}}" alt="" class="rounded-lg mb-6 max-h-96 object-contain bg-gray-100">
                @endif

                <div class="mb-6">
                    <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">
                        {{number_format($good->price, 2, '.', ' ')}} ₽
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        В наличии: {{$good->quantity}} шт.
                    </p>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Описание</h3>
                    <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line">{{$good->description}}</p>
                </div>

                @if($good->goodAttributes && $good->goodAttributes->count() > 0)
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Характеристики</h3>
                        <table class="w-full text-sm">
                            @foreach($good->goodAttributes as $attr)
                                <tr class="border-b dark:border-gray-700">
                                    <td class="py-2 text-gray-600 dark:text-gray-400">{{optional($attr->attribute)->name
                                        ?? 'Атрибут'}}</td>
                                    <td class="py-2 text-gray-900 dark:text-white font-medium">{{$attr->value}}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                @endif

                <div class="flex gap-4">
                    @auth
                        <form method="POST" action="{{route('cart.store')}}">
                            @csrf
                            <input type="hidden" name="goodID" value="{{$good->goodID}}">
                            <input type="number" name="amount" value="1" min="1" max="{{$good->quantity}}"
                                   class="w-20 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900">
                            <button class="px-6 py-3 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 font-semibold">
                                В корзину
                            </button>
                        </form>
                    @else
                        <a href="{{route('login')}}" class="px-6 py-3 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Войдите, чтобы купить
                        </a>
                    @endauth
                    <a href="{{route('catalog.index')}}" class="px-6 py-3 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">
                        Назад в каталог
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
