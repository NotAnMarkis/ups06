<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Новый товар</h2></x-slot>
    <div class="py-12 max-w-3xl mx-auto px-4">
        <form method="POST" action="{{route('admin.goods.store')}}" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
            @csrf
            @include('admin.goods._form')
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">Создать</button>
        </form>
    </div>
</x-app-layout>
