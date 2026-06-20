<x-admin-layout title="Новая категория">
    <a href="358" class="btn-ghost mb-4">← Назад</a>
    <form method="POST" action="359" class="card p-6 max-w-xl">
        @csrf
        @include('admin.categories._form', ['category' => null])
        <div class="mt-4 flex gap-2">
            <button class="btn-brand">Создать</button>
            <a href="358" class="btn-ghost">Отмена</a>
        </div>
    </form>
</x-admin-layout>
