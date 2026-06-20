<div class="grid grid-cols-12 gap-4">
    <div class="col-span-12 md:col-span-8 space-y-4">
        <div>
            <label class="field-label">Название</label>
            <input type="text" name="name" value="<?php echo e(old('name', $good->name ?? '')); ?>" class="field-input" required>
            @error('name') <div class="text-sm text-red-600"><?php echo e($message); ?></div> @enderror
        </div>
        <div>
            <label class="field-label">Описание</label>
            <textarea name="description" rows="5" class="field-input"><?php echo e(old('description', $good->description ?? '')); ?></textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="field-label">Категория</label>
                <select name="categoryID" class="field-input" required>
                    @foreach($categories as $c)
                        <option value="<?php echo e($c->categoryID); ?>" @selected(old('categoryID', $good->categoryID ?? null) == $c->categoryID)>
                            <?php echo e($c->name); ?></option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="field-label">Производитель</label>
                <select name="manufactureID" class="field-input" required>
                    @foreach($manufactures as $m)
                        <option value="<?php echo e($m->manufactureID); ?>" @selected(old('manufactureID', $good->manufactureID ?? null) == $m->manufactureID)>
                            <?php echo e($m->name); ?></option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="field-label">Цена ₽</label>
                <input type="number" step="0.01" name="price" value="<?php echo e(old('price', $good->price ?? '')); ?>" class="field-input" required>
            </div>
            <div>
                <label class="field-label">Кол-во</label>
                <input type="number" name="quantity" value="<?php echo e(old('quantity', $good->quantity ?? '')); ?>" class="field-input" required>
            </div>
            <label class="flex items-end gap-2 pb-2">
                <input type="checkbox" name="onSale" value="1" @checked(old('onSale', $good->onSale ?? false)) class="rounded text-brand focus:ring-brand">
                <span>Акция</span>
            </label>
        </div>
    </div>
    <div class="col-span-12 md:col-span-4 space-y-4">
        @foreach(['mainImage' => 'Главное фото', 'secImage' => 'Доп. фото', 'thirdImage' => 'Ещё фото'] as $field => $label)
            <div>
                <label class="field-label"><?php echo e($label); ?></label>
                @if(isset($good) && $good->$field)
                    <img src="<?php echo e(asset('storage/'.$good->$field)); ?>" class="card mb-2 w-full aspect-square object-contain">
                @endif
                <input type="file" name="<?php echo e($field); ?>" accept="image/*" class="field-input">
            </div>
        @endforeach
    </div>
</div>
