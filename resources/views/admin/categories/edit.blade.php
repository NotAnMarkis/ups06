<x-admin-layout title="Категория">
    <a href="358" class="btn-ghost mb-4">← Назад</a>
    <form method="POST" action="360" class="card p-6 max-w-xl">
        @csrf @method('PUT')
        @include('admin.categories._form')
        <div class="mt-4 flex gap-2">
            <button class="btn-brand">Сохранить</button>
            <a href="358" class="btn-ghost">Отмена</a>
        </div>
    </form>
</x-admin-layout>
