<x-admin-layout title="Категории">
    <div class="flex items-center justify-between mb-4">
        <div class="text-ink-500">Всего: <?php echo e($categories->total()); ?></div>
        <a href="<?php echo e(route('admin.categories.create')); ?>" class="btn-brand">+ Новая категория</a>
    </div>

    <div class="card overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-ink-50 text-left">
            <tr><th class="px-4 py-3 w-16">ID</th><th class="px-4 py-3">Название</th><th class="px-4 py-3 w-40">Действия</th></tr>
            </thead>
            <tbody class="divide-y divide-ink-100">
            @foreach($categories as $cat)
                <tr>
                    <td class="px-4 py-3"><?php echo e($cat->categoryID); ?></td>
                    <td class="px-4 py-3 font-medium"><?php echo e($cat->name); ?></td>
                    <td class="px-4 py-3 flex gap-2">
                        <a href="<?php echo e(route('admin.categories.edit', $cat)); ?>" class="btn-ghost px-3 py-1 text-sm">Изм.</a>
                        <form method="POST" action="<?php echo e(route('admin.categories.destroy', $cat)); ?>"
                              onsubmit="return confirm('Удалить?')">
                            @csrf @method('DELETE')
                            <button class="btn-danger px-3 py-1 text-sm">Удал.</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4"><?php echo $categories->links(); ?></div>
</x-admin-layout>
