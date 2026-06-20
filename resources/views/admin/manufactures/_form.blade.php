<div class="space-y-4">
    <div>
        <label class="field-label">Название</label>
        <input type="text" name="name" value="<?php echo e(old('name', $manufacture->name ?? '')); ?>" class="field-input" required>
        @error('name') <div class="text-sm text-red-600 mt-1"><?php echo e($message); ?></div> @enderror
    </div>
</div>
