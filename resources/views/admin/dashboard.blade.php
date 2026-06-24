<x-admin-layout title="Сводка">
    <div class="space-y-8">

        <section>
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-extrabold">Заказы в работе</h2>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn-ghost text-sm">Все заказы →</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($orderCards as $card)
                    @php
                        $accent = match($card['color']) {
                            'yellow' => 'border-l-yellow-400',
                            'blue'   => 'border-l-blue-400',
                            'purple' => 'border-l-purple-400',
                            'orange' => 'border-l-brand',
                            'green'  => 'border-l-green-500',
                            default  => 'border-l-ink-300',
                        };
                    @endphp
                    <a href="<?php echo e(route('admin.orders.index', ['status' => $card['key']])); ?>"
                       class="card card-hover p-5 border-l-8 <?php echo e($accent); ?>">
                        <div class="text-4xl font-extrabold leading-none"><?php echo e($card['count']); ?></div>
                        <div class="text-sm text-ink-500 mt-2"><?php echo e($card['label']); ?></div>
                    </a>
                @endforeach
            </div>
        </section>

        <section>
            <h2 class="text-lg font-extrabold mb-3">Выручка</h2>
            @php
                $revCards = [
                    ['Сегодня',   $revenue['today']],
                    ['Вчера',     $revenue['yesterday']],
                    ['За неделю', $revenue['week']],
                    ['За месяц',  $revenue['month']],
                ];
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($revCards as [$label, $value])
                    <div class="card p-5">
                        <div class="text-sm text-ink-500"><?php echo e($label); ?></div>
                        <div class="text-2xl font-extrabold mt-2"><?php echo e(number_format($value, 2, '.', ' ')); ?> ₽</div>
                    </div>
                @endforeach
            </div>
            <p class="text-xs text-ink-500 mt-2">Учитываются оплаченные заказы (без ожидающих оплаты и отменённых).</p>
        </section>

        <section>
            <h2 class="text-lg font-extrabold mb-3">Самые продаваемые товары</h2>
            <div class="card overflow-hidden">
                @forelse($topGoods as $i => $g)
                    <div class="flex items-center gap-4 p-4 <?php echo e(!$loop->last ? 'border-b border-ink-100' : ''); ?>">
                        <div class="text-2xl font-extrabold w-8 text-center text-brand"><?php echo e($i + 1); ?></div>
                        <div class="w-14 h-14 bg-ink-50 border-2 border-ink-900 flex items-center justify-center overflow-hidden shrink-0">
                            @if($g->mainImage)
                                <img src="<?php echo e(asset('storage/'.$g->mainImage)); ?>" class="w-full h-full object-contain">
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-semibold truncate"><?php echo e($g->name); ?></div>
                            <div class="text-sm text-ink-500">Продано: <?php echo e((int) $g->sold); ?> шт.</div>
                        </div>
                        <div class="text-right font-extrabold whitespace-nowrap"><?php echo e(number_format($g->revenue, 2, '.', ' ')); ?> ₽</div>
                    </div>
                @empty
                    <div class="p-6 text-center text-ink-500">Пока нет продаж</div>
                @endforelse
            </div>
        </section>

    </div>
</x-admin-layout>
