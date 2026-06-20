<x-app-layout>
    <div class="container-x">
        <nav class="text-sm text-ink-500 mb-4">
            <a href=" route('catalog.index') " class="hover:text-brand">Каталог</a>
            <span class="mx-1">/</span>
            <span> $good->category?->name </span>
            <span class="mx-1">/</span>
            <span class="text-ink-900"> $good->name </span>
        </nav>

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 md:col-span-6">
                <div class="card overflow-hidden">
                    <div class="aspect-square bg-ink-50 flex items-center justify-center">
                        @if($good->mainImage)
                            <img src=" asset('storage/' . $good->mainImage) " alt=" $good->name "
                                 class="w-full h-full object-contain">
                        @endif
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2 mt-3">
                    @foreach([$good->mainImage, $good->secImage, $good->thirdImage] as $img)
                        @if($img)
                            <div class="card aspect-square bg-ink-50 flex items-center justify-center">
                                <img src=" asset('storage/' . $img) " class="w-full h-full object-contain">
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="col-span-12 md:col-span-6">
                <div class="text-sm text-ink-500 mb-2"> $good->manufacture?->name </div>
                <h1 class="text-3xl font-extrabold mb-4"> $good->name </h1>

                <div class="card p-6">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="price text-4xl"> number_format($good->price, 0, '.', ' ')  ₽</div>
                        @if($good->onSale)
                            <span class="badge-sale">Акция</span>
                        @endif
                    </div>

                    <div class="text-sm mb-4">
                        @if($good->quantity > 0)
                            <span class="badge-ok">В наличии:  $good->quantity  шт.</span>
                        @else
                            <span class="badge-bad">Нет в наличии</span>
                        @endif
                    </div>

                    @auth
                        @if(auth()->user()->role !== 'admin')
                            <form method="POST" action=" route('cart.store') " class="flex gap-2">
                                @csrf
                                <input type="hidden" name="goodID" value=" $good->goodID ">
                                <input type="number" name="amount" value="1" min="1" max=" $good->quantity "
                                       class="field-input w-24">
                                <button class="btn-brand flex-1" @disabled($good->quantity < 1)>
                                    В корзину
                                </button>
                            </form>
                        @endif
                    @else
                        <a href=" route('login') " class="btn-brand w-full">Войти, чтобы купить</a>
                    @endauth
                </div>

                <div class="mt-6">
                    <h2 class="text-xl font-bold mb-2">Описание</h2>
                    <p class="text-ink-700 leading-relaxed whitespace-pre-line"> $good->description </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
