<x-admin-layout title="Категории">
    <x-slot name="header"><h2 class="font-semibold text-xl">Админ-панель</h2></x-slot>

    <div class="py-12 max-w-5xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-4 px-4">
        <a href="{{route('admin.categories.index')}}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg text-center">Категории</a>
        <a href="{{route('admin.manufactures.index')}}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg text-center">Производители</a>
        <a href="{{route('admin.goods.index')}}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg text-center">Товары</a>
        <a href="{{route('admin.orders.index')}}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg text-center">Заказы</a>
    </div>
</x-admin-layout>
