<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Производитель {{$manufacture->manufactureID}}</h2></x-slot>
    <div class="py-12 max-w-xl mx-auto px-4">
        <form method="POST" action="{{route('admin.manufactures.update', $manufacture)}}" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
            @csrf @method('PATCH')
            @include('admin.manufactures._form', ['manufacture' => $manufacture])
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">Сохранить</button>
        </form>
    </div>
</x-app-layout>
