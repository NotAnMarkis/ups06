<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{csrf_token()}}">
    <title>UPS06</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-ink-50 min-h-screen flex items-center justify-center px-4">
<div class="w-full max-w-md">
    <a href="{{route('home')}}" class="flex items-center justify-center gap-2 mb-6">
        <div class="w-10 h-10 rounded-xl2 bg-brand flex items-center justify-center text-white font-extrabold">U</div>
        <span class="font-extrabold text-xl">ddn<span class="text-brand">-d</span></span>
    </a>
    <div class="card p-8">
        {{$slot}}
    </div>
</div>
</body>
</html>
