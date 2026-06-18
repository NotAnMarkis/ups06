@php $good = $good ?? null; @endphp
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium">Название</label>
        <input name="name" value="{{old('name', $good->name ?? '')}}" class="mt-1 w-full rounded-md">
        @error('name')<p class="text-red-600 text-sm">{{$message}}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium">Цена</label>
        <input name="price" type="number" step="0.01" value="{{old('price', $good->price ?? '')}}" class="mt-1 w-full rounded-md">
        @error('price')<p class="text-red-600 text-sm">{{$message}}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium">Категория</label>
        <select name="categoryID" class="mt-1 w-full rounded-md">
            @foreach($categories as $c)
                <option value="{{$c->categoryID}}" @selected(old('categoryID', $good->categoryID ?? null) == $c->categoryID)>
                    {{$c->name}}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium">Производитель</label>
        <select name="manufactureID" class="mt-1 w-full rounded-md">
            @foreach($manufactures as $m)
                <option value="{{$m->manufactureID}}" @selected(old('manufactureID', $good->manufactureID ?? null) == $m->manufactureID)> $m->name </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium">Остаток</label>
        <input name="quantity" type="number" value="{{old('quantity', $good->quantity ?? 0)}}" class="mt-1 w-full rounded-md">
    </div>
    <div class="flex items-center">
        <label class="inline-flex items-center mt-6">
            <input type="hidden" name="onSale" value="0">
            <input type="checkbox" name="onSale" value="1" @checked(old('onSale', $good->onSale ?? false))>
            <span class="ml-2">В продаже</span>
        </label>
    </div>
</div>
<div>
    <label class="block text-sm font-medium">Описание</label>
    <textarea name="description" rows="4" class="mt-1 w-full rounded-md">{{old('description', $good->description ?? '')}}</textarea>
</div>
<div class="grid grid-cols-3 gap-4">
    <div>
        <label class="block text-sm font-medium">Главное фото</label>
        <input type="file" name="mainImage" accept="image/*">
    </div>
    <div>
        <label class="block text-sm font-medium">Фото 2</label>
        <input type="file" name="secImage" accept="image/*">
    </div>
    <div>
        <label class="block text-sm font-medium">Фото 3</label>
        <input type="file" name="thirdImage" accept="image/*">
    </div>
</div>
