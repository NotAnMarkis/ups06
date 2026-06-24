<x-app-layout>
    <div class="container-x">
        <h1 class="text-2xl font-extrabold mb-6">Корзина</h1>

        @php $reduced = session('reducedGoods', []); @endphp

        @if($items->isEmpty())
            <div class="card p-12 text-center text-ink-500">
                Корзина пуста. <a href="<?php echo e(route('catalog.index')); ?>" class="text-brand font-semibold">Перейти в каталог</a>
            </div>
        @else
            <div class="grid grid-cols-12 gap-6">
                <div class="col-span-12 lg:col-span-8 space-y-3">
                    @foreach($items as $item)
                        <div class="card p-4 flex items-center gap-4 <?php echo e(in_array($item->goodID, $reduced) ? 'bg-amber-50 border-amber-400' : ''); ?>">
                            <a href="<?php echo e(route('catalog.show', $item->good->goodID)); ?>"
                               class="w-24 h-24 rounded-xl2 bg-ink-50 flex items-center justify-center overflow-hidden shrink-0">
                                @if($item->good->mainImage)
                                    <img src="<?php echo e(asset('storage/' . $item->good->mainImage)); ?>" class="w-full h-full object-contain">
                                @endif
                            </a>
                            <div class="flex-1 min-w-0">
                                <a href="<?php echo e(route('catalog.show', $item->good->goodID)); ?>" class="font-semibold hover:text-brand line-clamp-2">
                                    <?php echo e($item->good->name); ?>
                                </a>
                                <div class="text-sm text-ink-500 mt-1"><?php echo e(number_format($item->good->price, 0, '.', ' ')); ?> ₽ × <?php echo e($item->amount); ?></div>
                                @if(in_array($item->goodID, $reduced))
                                    <div class="text-xs font-semibold text-amber-700 mt-1">Количество изменено — в наличии осталось <?php echo e($item->good->quantity); ?> шт.</div>
                                @endif
                            </div>

                            <form method="POST" action="<?php echo e(route('cart.update', $item->goodID)); ?>" class="flex items-center gap-1">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="amount" value="<?php echo e($item->amount); ?>" min="1" max="<?php echo e($item->good->quantity); ?>"
                                       class="field-input w-20 text-center">
                                <button class="btn-ghost px-3">OK</button>
                            </form>

                            <div class="price w-28 text-right"><?php echo e(number_format($item->good->price * $item->amount, 0, '.', ' ')); ?> ₽</div>

                            <form method="POST" action="<?php echo e(route('cart.destroy', $item->goodID)); ?>">
                                @csrf
                                @method('DELETE')
                                <button class="text-ink-500 hover:text-red-600 p-2" title="Удалить">
                                    ✕
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <aside class="col-span-12 lg:col-span-4">
                    <div class="card p-6 lg:sticky lg:top-20">
                        <div class="flex justify-between mb-2">
                            <span class="text-ink-500">Товаров</span>
                            <span class="font-semibold"><?php echo e($items->sum('amount')); ?></span>
                        </div>
                        <div class="flex justify-between mb-4">
                            <span class="text-ink-500">Итого</span>
                            <span class="price"><?php echo e(number_format($total, 0, '.', ' ')); ?> ₽</span>
                        </div>
                        <a href="<?php echo e(route('checkout.index')); ?>" class="btn-brand w-full">Оформить заказ</a>
                    </div>
                </aside>
            </div>
        @endif
    </div>
</x-app-layout>
