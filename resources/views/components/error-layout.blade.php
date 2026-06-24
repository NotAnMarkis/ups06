@props(['code' => '500', 'message' => 'Server Error'])
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($code); ?> — DDN</title>
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans bg-ink-50 min-h-screen flex items-center justify-center px-4 py-10">
<div class="w-full max-w-lg">
    <div class="card overflow-hidden text-center">
        <a href="/" class="flex items-center justify-center gap-3 bg-ink-900 px-5 py-4">
            <span class="w-9 h-9 bg-brand border-2 border-white flex items-center justify-center text-ink-900 font-extrabold">D</span>
            <span class="font-extrabold text-white uppercase tracking-[0.3em] text-lg">DD<span class="text-brand">N</span></span>
        </a>
        <div class="p-8 space-y-5">
            <div class="text-7xl font-extrabold leading-none"><?php echo e($code); ?></div>
            <img src="https://http.cat/<?php echo e($code); ?>" alt="<?php echo e($message); ?>"
                 class="mx-auto rounded-xl2 border-2 border-ink-900 max-h-72"
                 onerror="this.style.display='none'">
            <p class="text-lg font-semibold text-ink-700"><?php echo e($message); ?></p>
            <a href="/" class="btn-brand inline-block">На главную</a>
        </div>
    </div>
</div>
</body>
</html>
