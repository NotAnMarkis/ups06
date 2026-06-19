<x-admin-layout title="Категории">
    <x-slot name="header"><h2 class="font-semibold text-xl">Производители</h2></x-slot>
    <div class="py-12 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('ok'))<div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{session('ok')}}</div>@endif
        <a href="{{route('admin.manufactures.create')}}" class="inline-block mb-4 px-4 py-2 bg-indigo-600 text-white rounded">Добавить</a>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700 text-left text-sm">
                <tr><th class="p-3">ID</th><th class="p-3">Название</th><th class="p-3"></th></tr>
                </thead>
                <tbody>
                @foreach($manufactures as $c)
                    <tr class="border-t dark:border-gray-700">
                        <td class="p-3">{{$c->manufactureID}}</td>
                        <td class="p-3">{{$c->name}}</td>
                        <td class="p-3 text-right space-x-2">
                            <a href="{{route('admin.manufactures.edit', $c)}}" class="text-indigo-600">Редактировать</a>
                            <form method="POST" action="{{route('admin.manufactures.destroy', $c)}}" class="inline" onsubmit="return confirm('Удалить?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{$manufactures->links()}}</div>
    </div>
</x-admin-layout>
