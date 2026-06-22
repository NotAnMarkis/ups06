<x-app-layout>
    <div class="container-x max-w-4xl">
        <h1 class="text-2xl font-extrabold mb-6">Оформление заказа</h1>

        @if($errors->any())
            <div class="card p-4 mb-4 border border-red-300 bg-red-50 text-red-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li><?php echo e($error); ?></li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="<?php echo e(route('checkout.store')); ?>" class="grid grid-cols-12 gap-6">
            @csrf
            <div class="col-span-12 lg:col-span-8 space-y-4">
                <div class="card p-6">
                    <h2 class="font-bold mb-4">Способ получения</h2>
                    <div class="space-y-2">
                        <label class="flex items-start gap-3 p-3 rounded-xl2 border border-ink-300 hover:border-brand cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-brand-soft">
                            <input type="radio" name="takeVariant" value="selfcarry" @checked(old('takeVariant', 'selfcarry') === 'selfcarry') class="mt-1 text-brand focus:ring-brand">
                            <div>
                                <div class="font-semibold">Самовывоз</div>
                                <div class="text-sm text-ink-500">Из магазина — бесплатно</div>
                            </div>
                        </label>
                        <label class="flex items-start gap-3 p-3 rounded-xl2 border border-ink-300 hover:border-brand cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-brand-soft">
                            <input type="radio" name="takeVariant" value="delivery" @checked(old('takeVariant') === 'delivery') class="mt-1 text-brand focus:ring-brand">
                            <div>
                                <div class="font-semibold">Доставка</div>
                                <div class="text-sm text-ink-500">По адресу, указанному в профиле</div>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="card p-6">
                    <h2 class="font-bold mb-4">Покупатель</h2>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div><span class="text-ink-500">ФИО:</span> <?php echo e(auth()->user()->surname); ?> <?php echo e(auth()->user()->name); ?> <?php echo e(auth()->user()->patronymic); ?></div>
                        <div><span class="text-ink-500">Телефон:</span> <?php echo e(auth()->user()->phone ?: '—'); ?></div>
                        <div><span class="text-ink-500">Email:</span> <?php echo e(auth()->user()->email); ?></div>
                        <div><span class="text-ink-500">Адрес:</span> <?php echo e(auth()->user()->address ?: '—'); ?></div>
                    </div>
                    <p class="text-xs text-ink-500 mt-3">Для доставки нужно указать адрес и телефон в <a href="<?php echo e(route('profile.edit')); ?>" class="text-brand font-semibold">профиле</a>.</p>
                </div>

                <div class="card p-6">
                    <h2 class="font-bold mb-4">Товары</h2>
                    <div class="divide-y divide-ink-100">
                        @foreach($items as $item)
                            <div class="py-3 flex items-center gap-3">
                                <div class="flex-1"><?php echo e($item->good->name); ?></div>
                                <div class="text-ink-500">× <?php echo e($item->amount); ?></div>
                                <div class="font-semibold w-28 text-right"><?php echo e(number_format($item->good->price * $item->amount, 0, '.', ' ')); ?> ₽</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <aside class="col-span-12 lg:col-span-4">
                <div class="card p-6 lg:sticky lg:top-20 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-ink-500">Сумма</span>
                        <span class="font-semibold"><?php echo e(number_format($total, 0, '.', ' ')); ?> ₽</span>
                    </div>
                    <div class="flex justify-between text-lg pt-3 border-t border-ink-100">
                        <span class="font-bold">К оплате</span>
                        <span class="price"><?php echo e(number_format($total, 0, '.', ' ')); ?> ₽</span>
                    </div>
                    <button class="btn-brand w-full">Оплатить через ЮKassa</button>
                    <p class="text-xs text-ink-500 text-center">Нажимая, вы соглашаетесь с условиями оферты</p>
                </div>
            </aside>
        </form>
    </div>
</x-app-layout>
