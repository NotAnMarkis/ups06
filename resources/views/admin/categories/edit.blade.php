<x-admin-layout title="Категория">
    <a href="<?php echo e(route('admin.categories.index')); ?>" class="btn-ghost mb-4">← Назад</a>
    <form method="POST" action="<?php echo e(route('admin.categories.update', $category)); ?>" class="card p-6 max-w-xl">
        @csrf @method('PUT')
        @include('admin.categories._form')
        <div class="mt-4 flex gap-2">
            <button class="btn-brand">Сохранить</button>
            <a href="<?php echo e(route('admin.categories.index')); ?>" class="btn-ghost">Отмена</a>
        </div>
    </form>
</x-admin-layout>
