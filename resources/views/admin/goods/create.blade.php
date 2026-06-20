<x-admin-layout title="Новый товар">
    <a href="<?php echo e(route('admin.goods.index')); ?>" class="btn-ghost mb-4">← Назад</a>
    <form method="POST" action="<?php echo e(route('admin.goods.store')); ?>" enctype="multipart/form-data" class="card p-6">
        @csrf
        @include('admin.goods._form', ['good' => null])
        <div class="mt-4 flex gap-2">
            <button class="btn-brand">Создать</button>
            <a href="<?php echo e(route('admin.goods.index')); ?>" class="btn-ghost">Отмена</a>
        </div>
    </form>
</x-admin-layout>
