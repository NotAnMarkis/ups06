@props(['title' => 'Админ-панель'])
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Админ — <?php echo e($title); ?></title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-ink-50 text-ink-900">
<div class="min-h-screen flex">
    <aside class="w-64 bg-ink-900 text-white flex flex-col">
        <div class="px-6 py-5 border-b border-ink-700 flex items-center gap-2">
            <div class="w-8 h-8 rounded-xl2 bg-brand flex items-center justify-center font-extrabold">U</div>
            <span class="font-extrabold">UPS<span class="text-brand">06</span> · admin</span>
        </div>
        @php
            $links = [
                ['admin.dashboard',          'Сводка'],
                ['admin.orders.index',       'Заказы'],
                ['admin.goods.index',        'Товары'],
                ['admin.categories.index',   'Категории'],
                ['admin.manufactures.index', 'Производители'],
            ];
        @endphp
        <nav class="flex-1 px-3 py-4 space-y-1">
            @foreach($links as [$route, $label])
                <a href="<?php echo e(route($route)); ?>"
                   class="block px-3 py-2 rounded-xl2 transition <?php echo e(request()->routeIs($route) || request()->routeIs($route.'.*') ? 'bg-brand text-white' : 'hover:bg-ink-700'); ?>">
                    <?php echo e($label); ?>
                </a>
            @endforeach
        </nav>
        <form method="POST" action="<?php echo e(route('logout')); ?>" class="p-3 border-t border-ink-700">
            @csrf
            <button class="w-full btn bg-ink-700 hover:bg-red-600 text-white">Выйти</button>
        </form>
    </aside>

    <main class="flex-1 min-w-0">
        <header class="bg-white border-b border-ink-100 px-8 py-4 flex items-center justify-between">
            <h1 class="text-xl font-bold"><?php echo e($title); ?></h1>
            <div class="text-sm text-ink-500"><?php echo e(auth()->user()->name ?? ''); ?> (admin)</div>
        </header>
        <div class="p-8">
            @if(session('ok') || session('success'))
                <div class="card p-3 mb-4 border-l-4 border-green-500 text-green-700"><?php echo e(session('ok') ?? session('success')); ?></div>
            @endif
            @if(session('error'))
                <div class="card p-3 mb-4 border-l-4 border-red-500 text-red-700"><?php echo e(session('error')); ?></div>
            @endif
            <?php echo e($slot); ?>
        </div>
    </main>
</div>
</body>
</html>
