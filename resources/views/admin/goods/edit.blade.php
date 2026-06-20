<x-admin-layout :title="'Товар: '.$good->name">
    <a href="<?php echo e(route('admin.goods.index')); ?>" class="btn-ghost mb-4">← Назад</a>
    <form method="POST" action="<?php echo e(route('admin.goods.update', $good)); ?>" enctype="multipart/form-data" class="card p-6">
        @csrf @method('PATCH')
        @include('admin.goods._form', ['good' => $good])
        <div class="mt-4 flex gap-2">
            <button class="btn-brand">Сохранить</button>
            <a href="<?php echo e(route('admin.goods.index')); ?>" class="btn-ghost">Отмена</a>
        </div>
    </form>
</x-admin-layout>
