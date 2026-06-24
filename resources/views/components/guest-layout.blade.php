<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>DDN</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2064%2064'%3E%3Crect%20width='64'%20height='64'%20fill='%230F1419'/%3E%3Ctext%20x='32'%20y='46'%20font-family='Tahoma,Verdana,sans-serif'%20font-size='46'%20font-weight='bold'%20fill='%23FC8C12'%20text-anchor='middle'%3ED%3C/text%3E%3C/svg%3E">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-ink-50 min-h-screen flex items-center justify-center px-4 py-10">
<div class="w-full max-w-md">
    <div class="card overflow-hidden">
        <a href="<?php echo e(route('catalog.index')); ?>" class="flex items-center justify-center gap-3 bg-ink-900 px-5 py-5">
            <span class="w-11 h-11 bg-brand border-2 border-white flex items-center justify-center text-ink-900 font-extrabold text-xl">D</span>
            <span class="font-extrabold text-white uppercase tracking-[0.3em] text-2xl">DD<span class="text-brand">N</span></span>
        </a>
        <div class="p-8">
            <?php echo e($slot); ?>
        </div>
    </div>
    <p class="text-center text-xs text-ink-500 mt-4 uppercase tracking-wider">© DDN — интернет-магазин</p>
</div>
</body>
</html>
