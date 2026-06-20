<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'UPS06')); ?></title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-ink-50 text-ink-900 antialiased min-h-screen flex flex-col">
@include('layouts.navigation')

@if(session('success') || session('ok'))
    <div class="container-x mt-4">
        <div class="card p-4 border-l-4 border-green-500 text-green-700"><?php echo e(session('success') ?? session('ok')); ?></div>
    </div>
@endif
@if(session('error'))
    <div class="container-x mt-4">
        <div class="card p-4 border-l-4 border-red-500 text-red-700"><?php echo e(session('error')); ?></div>
    </div>
@endif

<main class="py-8 flex-1">
    <?php echo e($slot); ?>

</main>

<footer class="border-t border-ink-100 bg-white mt-8">
    <div class="container-x py-8 text-sm text-ink-500 flex flex-wrap gap-4 justify-between">
        <div>© <?php echo e(date('Y')); ?> UPS06 — интернет-магазин.</div>
        <div>Учебный проект</div>
    </div>
</footer>
</body>
</html>
