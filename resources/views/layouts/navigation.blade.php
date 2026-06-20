<nav class="bg-white border-b border-ink-100 sticky top-0 z-40">
    <div class="container-x">
        <div class="flex items-center h-16 gap-6">
            <a href="<?php echo e(route('catalog.index')); ?>" class="flex items-center gap-2">
                <div class="w-9 h-9 rounded-xl2 bg-brand flex items-center justify-center text-white font-extrabold">U</div>
                <span class="font-extrabold text-lg tracking-tight">UPS<span class="text-brand">06</span></span>
            </a>

            @if(!auth()->check() || auth()->user()->role !== 'admin')
                <form action="<?php echo e(route('catalog.index')); ?>" method="GET" class="flex-1 max-w-2xl">
                    <div class="relative">
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                               placeholder="Поиск по каталогу..."
                               class="field-input pl-10 pr-4 py-2">
                        <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-ink-500"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                        </svg>
                    </div>
                </form>
            @endif

            <div class="ml-auto flex items-center gap-2">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn-ghost">Админ-панель</a>
                    @else
                        <a href="<?php echo e(route('cart.index')); ?>" class="btn-ghost relative">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9m-9-9v9m4-9v9"/>
                            </svg>
                            Корзина
                            @php($cartCount = (int) auth()->user()->bin()->sum('amount'))
                            @if($cartCount > 0)
                                <span class="absolute -top-1 -right-1 bg-brand text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">
                                    <?php echo e($cartCount); ?>
                                </span>
                            @endif
                        </a>
                        <a href="<?php echo e(route('orders.index')); ?>" class="btn-ghost">Заказы</a>
                    @endif

                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="btn-ghost">
                            <?php echo e(auth()->user()->name); ?>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open" @click.outside="open = false" x-cloak
                             class="absolute right-0 mt-2 w-48 card py-1 z-50">
                            @if(auth()->user()->role !== 'admin')
                                <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-2 hover:bg-ink-50">Профиль</a>
                            @endif
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                @csrf
                                <button class="w-full text-left px-4 py-2 hover:bg-ink-50 text-red-600">
                                    Выйти
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="<?php echo e(route('login')); ?>" class="btn-ghost">Войти</a>
                    <a href="<?php echo e(route('register')); ?>" class="btn-brand">Регистрация</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
