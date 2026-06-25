<style>[x-cloak]{display:none!important}</style>
<section class="space-y-4" x-data="{ open: <?php echo e($errors->userDeletion->isNotEmpty() ? 'true' : 'false'); ?> }">
    <header>
        <h2 class="text-lg font-bold text-ink-900">Удалить аккаунт</h2>
        <p class="mt-1 text-sm text-ink-500">Аккаунт будет деактивирован: вы выйдете из системы и больше не сможете войти под старыми данными. Ваши заказы и платежи при этом сохранятся.</p>
    </header>

    <button type="button" class="btn-danger" x-on:click="open = true">Удалить аккаунт</button>

    <div x-show="open" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="background: rgba(15,20,25,.6)">
        <div class="card p-6 w-full max-w-md" x-on:click.outside="open = false">
            <form method="post" action="<?php echo e(route('profile.destroy')); ?>">
                @csrf
                @method('delete')

                <h2 class="text-lg font-bold text-ink-900">Вы уверены, что хотите удалить свой аккаунт?</h2>
                <p class="mt-2 text-sm text-ink-500">Для подтверждения введите свой логин и нажмите «Да».</p>

                <div class="mt-4">
                    <label for="delete_login" class="field-label">Логин</label>
                    <input id="delete_login" name="login" type="text" class="field-input mt-1" placeholder="Ваш логин" autocomplete="off">
                    @error('login', 'userDeletion')
                        <p class="text-sm text-red-600 mt-1"><?php echo e($message); ?></p>
                    @enderror
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" class="btn-ghost" x-on:click="open = false">Нет</button>
                    <button type="submit" class="btn-danger">Да</button>
                </div>
            </form>
        </div>
    </div>
</section>
