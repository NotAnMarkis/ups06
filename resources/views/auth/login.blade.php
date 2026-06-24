<x-guest-layout>
    <h1 class="text-xl font-extrabold mb-4">Вход</h1>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="login" value="Логин" />
            <x-text-input id="login" name="login" type="text" required autofocus :value="old('login')" />
            <x-input-error :messages="$errors->get('login')" class="mt-1 text-sm text-red-600" />
        </div>
        <div>
            <x-input-label for="password" value="Пароль" />
            <x-text-input id="password" name="password" type="password" required />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm text-red-600" />
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember" class="border-2 border-ink-900 text-brand focus:ring-0">
            Запомнить меня
        </label>
        <x-primary-button class="w-full">Войти</x-primary-button>
        <div class="text-center text-sm text-ink-500">
            Нет аккаунта?
            <a href="<?php echo e(route('register')); ?>" class="text-brand font-semibold">Зарегистрироваться</a>
        </div>
    </form>
</x-guest-layout>
