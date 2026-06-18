<x-guest-layout>
    <form method="POST" action="{{route('register')}}">
        @csrf

        <div>
            <x-input-label for="surname" value="Фамилия" />
            <x-text-input id="surname" name="surname" type="text" :value="old('surname')" required />
            <x-input-error :messages="$errors->get('surname')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="name" value="Имя" />
            <x-text-input id="name" name="name" type="text" :value="old('name')" required />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="patronymic" value="Отчество" />
            <x-text-input id="patronymic" name="patronymic" type="text" :value="old('patronymic')" />
            <x-input-error :messages="$errors->get('patronymic')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="login" value="Логин" />
            <x-text-input id="login" name="login" type="text" :value="old('login')" required />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" :value="old('email')" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="phone" value="Телефон (12 цифр)" />
            <x-text-input id="phone" name="phone" type="text" :value="old('phone')" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Пароль" />
            <x-text-input id="password" name="password" type="password" required />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Повтор пароля" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" required />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a href="{{route('login')}}" class="text-sm">Уже есть аккаунт?</a>
            <x-primary-button class="ms-4">Зарегистрироваться</x-primary-button>
        </div>
    </form>
</x-guest-layout>
