<section>
    <header>
        <h2 class="text-lg font-bold text-ink-900">Информация профиля</h2>
        <p class="mt-1 text-sm text-ink-500">Обновите ФИО, контактные данные и адрес вашего аккаунта.</p>
    </header>

    <form method="post" action="<?php echo e(route('profile.update')); ?>" class="mt-6 space-y-4">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div>
                <x-input-label for="surname" value="Фамилия" />
                <x-text-input id="surname" name="surname" type="text" class="mt-1 block w-full" :value="old('surname', $user->surname)" required autofocus autocomplete="family-name" />
                <x-input-error class="mt-1 text-sm text-red-600" :messages="$errors->get('surname')" />
            </div>
            <div>
                <x-input-label for="name" value="Имя" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autocomplete="given-name" />
                <x-input-error class="mt-1 text-sm text-red-600" :messages="$errors->get('name')" />
            </div>
            <div>
                <x-input-label for="patronymic" value="Отчество" />
                <x-text-input id="patronymic" name="patronymic" type="text" class="mt-1 block w-full" :value="old('patronymic', $user->patronymic)" autocomplete="additional-name" />
                <x-input-error class="mt-1 text-sm text-red-600" :messages="$errors->get('patronymic')" />
            </div>
        </div>

        <div>
            <x-input-label for="email" value="Электронная почта" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" autocomplete="email" />
            <x-input-error class="mt-1 text-sm text-red-600" :messages="$errors->get('email')" />
        </div>

        <div x-data="phoneField('<?php echo e(old('phone', $user->phone)); ?>')">
            <x-input-label for="phone" value="Телефон" />
            <input id="phone" name="phone" type="tel" inputmode="numeric" maxlength="12"
                   placeholder="+70000000000" class="field-input mt-1 block w-full"
                   x-model="value" x-on:input="normalize()" x-on:focus="ensurePrefix()" x-on:blur="blurClean()">
            <p class="mt-1 text-xs text-ink-500">Формат: +7 и 10 цифр</p>
            <x-input-error class="mt-1 text-sm text-red-600" :messages="$errors->get('phone')" />
        </div>

        <div>
            <x-input-label for="address" value="Адрес" />
            <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $user->address)" autocomplete="street-address" />
            <x-input-error class="mt-1 text-sm text-red-600" :messages="$errors->get('address')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Сохранить</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-ink-500"
                >Сохранено.</p>
            @endif
        </div>
    </form>
</section>
