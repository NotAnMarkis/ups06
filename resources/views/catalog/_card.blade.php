<a href="{{e(route('catalog.show', $good->goodID))}}"
   class="card card-hover overflow-hidden flex flex-col group">
    <div class="aspect-square bg-ink-50 flex items-center justify-center overflow-hidden">
        @if($good->mainImage)
            <img src="{{e(asset('storage/' . $good->mainImage))}}" alt="{{e($good->name)}}"
                 class="w-full h-full object-contain group-hover:scale-105 transition">
        @else
            <div class="text-ink-300 text-sm">Нет фото</div>
        @endif
    </div>

    <div class="p-4 flex-1 flex flex-col gap-2">
        <div class="text-xs text-ink-500">{{e($good->manufacture?->name)}}</div>
        <h3 class="font-semibold leading-snug line-clamp-2 min-h-[2.5rem]">
            {{e($good->name)}}
        </h3>

        <div class="mt-auto pt-2">
            <div class="price">{{e(number_format($good->price, 0, '.', ' '))}} ₽</div>
        </div>
    </div>

    <form method="POST" action="{{e(route('cart.store'))}}"
          class="p-4 pt-0" onclick="event.stopPropagation();">
        @csrf
        <input type="hidden" name="goodID" value="{{e($good->goodID)}}">
        <input type="hidden" name="amount" value="1">
        <button type="submit" class="btn-brand w-full" @disabled($good->quantity < 1)>
            В корзину
        </button>
    </form>
</a>
