<x-admin-layout title="Новый производитель">
    <a href="<?php echo e(route('admin.manufactures.index')); ?>" class="btn-ghost mb-4">← Назад</a>
    <form method="POST" action="<?php echo e(route('admin.manufactures.store')); ?>" class="card p-6 max-w-xl">
        @csrf
        @include('admin.manufactures._form', ['manufacture' => null])
        <div class="mt-4 flex gap-2">
            <button class="btn-brand">Создать</button>
            <a href="<?php echo e(route('admin.manufactures.index')); ?>" class="btn-ghost">Отмена</a>
        </div>
    </form>
</x-admin-layout>
