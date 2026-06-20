<x-admin-layout title="Производитель">
    <a href="<?php echo e(route('admin.manufactures.index')); ?>" class="btn-ghost mb-4">← Назад</a>
    <form method="POST" action="<?php echo e(route('admin.manufactures.update', $manufacture)); ?>" class="card p-6 max-w-xl">
        @csrf @method('PUT')
        @include('admin.manufactures._form')
        <div class="mt-4 flex gap-2">
            <button class="btn-brand">Сохранить</button>
            <a href="<?php echo e(route('admin.manufactures.index')); ?>" class="btn-ghost">Отмена</a>
        </div>
    </form>
</x-admin-layout>
