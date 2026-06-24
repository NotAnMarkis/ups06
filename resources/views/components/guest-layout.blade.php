<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>UPS06</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-ink-50 min-h-screen flex items-center justify-center px-4 py-10">
<div class="w-full max-w-md">
    <div class="card overflow-hidden">
        <a href="<?php echo e(route('catalog.index')); ?>" class="flex items-center gap-2 bg-ink-900 px-5 py-3">
            <span class="w-7 h-7 bg-brand border-2 border-white flex items-center justify-center text-ink-900 font-extrabold text-sm">U</span>
            <span class="font-extrabold text-white uppercase tracking-widest text-sm">UPS<span class="text-brand">06</span></span>
        </a>
        <div class="p-8">
            <?php echo e($slot); ?>
        </div>
    </div>
    <p class="text-center text-xs text-ink-500 mt-4 uppercase tracking-wider">© UPS06 — интернет-магазин</p>
</div>
</body>
</html>
