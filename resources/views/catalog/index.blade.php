<x-app-layout>
    <div class="container-x">
        <div class="grid grid-cols-12 gap-6">
            <aside class="col-span-12 lg:col-span-3">
                <div class="card p-4 lg:sticky lg:top-20">
                    <h3 class="font-bold text-lg mb-4">Фильтры</h3>
                    <form method="GET" class="space-y-4">
                        @if(request('search'))
                            <input type="hidden" name="search" value="<?php echo e(request('search')); ?>">
                        @endif
                        <div>
                            <label class="field-label">Категория</label>
                            <select name="category" class="field-input">
                                <option value="">Все</option>
                                @foreach($categories as $c)
                                    <option value="<?php echo e($c->categoryID); ?>" @selected(request('category') == $c->categoryID)>
                                        <?php echo e($c->name); ?>
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="field-label">Производитель</label>
                            <select name="manufacture" class="field-input">
                                <option value="">Все</option>
                                @foreach($manufactures as $m)
                                    <option value="<?php echo e($m->manufactureID); ?>" @selected(request('manufacture') == $m->manufactureID)>
                                        <?php echo e($m->name); ?>
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="field-label">От</label>
                                <input type="number" name="price_from" value="<?php echo e(request('price_from')); ?>" class="field-input">
                            </div>
                            <div>
                                <label class="field-label">До</label>
                                <input type="number" name="price_to" value="<?php echo e(request('price_to')); ?>" class="field-input">
                            </div>
                        </div>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="in_stock" value="1" @checked(request('in_stock'))
                            class="border-2 border-ink-900 text-brand focus:ring-0">
                            <span class="text-sm">В наличии</span>
                        </label>
                        <button class="btn-brand w-full">Применить</button>
                        <a href="<?php echo e(route('catalog.index')); ?>" class="btn-ghost w-full">Сбросить</a>
                    </form>
                </div>
            </aside>

            <section class="col-span-12 lg:col-span-9">
                <div class="flex items-center justify-between mb-4">
                    <h1 class="text-2xl font-extrabold">Каталог</h1>
                    <form method="GET" class="flex items-center gap-2">
                        @foreach(request()->except('sort', 'page') as $k => $v)
                            <input type="hidden" name="<?php echo e($k); ?>" value="<?php echo e($v); ?>">
                        @endforeach
                        <select name="sort" class="field-input w-auto" onchange="this.form.submit()">
                            <option value="new"        @selected(request('sort') === 'new')>Сначала новые</option>
                            <option value="price_asc"  @selected(request('sort') === 'price_asc')>Сначала дешёвые</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>Сначала дорогие</option>
                            <option value="name"       @selected(request('sort') === 'name')>По названию</option>
                        </select>
                    </form>
                </div>

                @if($goods->count() === 0)
                    <div class="card p-12 text-center text-ink-500">
                        Ничего не найдено. Попробуй сбросить фильтры.
                    </div>
                @else
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                        @foreach($goods as $good)
                            @include('catalog._card', ['good' => $good])
                        @endforeach
                    </div>
                    <div class="mt-6"><?php echo $goods->links(); ?></div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
