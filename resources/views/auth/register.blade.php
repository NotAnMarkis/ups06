<x-guest-layout>
    <h1 class="text-xl font-extrabold mb-4">Регистрация</h1>

    <form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-4">
        @csrf
        <div class="grid grid-cols-2 gap-3">
            <div>
                <x-input-label for="surname" value="Фамилия" />
                <x-text-input id="surname" name="surname" :value="old('surname')" required />
                <x-input-error :messages="$errors->get('surname')" class="mt-1 text-sm text-red-600" />
            </div>
            <div>
                <x-input-label for="name" value="Имя" />
                <x-text-input id="name" name="name" :value="old('name')" required />
                <x-input-error :messages="$errors->get('name')" class="mt-1 text-sm text-red-600" />
            </div>
        </div>
        <div>
            <x-input-label for="patronymic" value="Отчество" />
            <x-text-input id="patronymic" name="patronymic" :value="old('patronymic')" />
        </div>
        <div x-data="phoneField('<?php echo e(old('phone')); ?>')">
            <x-input-label for="phone" value="Телефон" />
            <input id="phone" name="phone" type="tel" inputmode="numeric" maxlength="12"
                   placeholder="+70000000000" class="field-input"
                   x-model="value" x-on:input="normalize()" x-on:focus="ensurePrefix()" x-on:blur="blurClean()">
            <p class="mt-1 text-xs text-ink-500">Формат: +7 и 10 цифр</p>
            <x-input-error :messages="$errors->get('phone')" class="mt-1 text-sm text-red-600" />
        </div>
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" :value="old('email')"/>
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-sm text-red-600" />
        </div>
        <div>
            <x-input-label for="login" value="Логин" />
            <x-text-input id="login" name="login" :value="old('login')" required />
            <x-input-error :messages="$errors->get('login')" class="mt-1 text-sm text-red-600" />
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <x-input-label for="password" value="Пароль" />
                <x-text-input id="password" name="password" type="password" required />
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-sm text-red-600" />
            </div>
            <div>
                <x-input-label for="password_confirmation" value="Повторите" />
                <x-text-input id="password_confirmation" name="password_confirmation" type="password" required />
            </div>
        </div>
        <x-primary-button class="w-full">Создать аккаунт</x-primary-button>
        <div class="text-center text-sm text-ink-500">
            Уже зарегистрированы?
            <a href="<?php echo e(route('login')); ?>" class="text-brand font-semibold">Войти</a>
        </div>
    </form>
</x-guest-layout>
