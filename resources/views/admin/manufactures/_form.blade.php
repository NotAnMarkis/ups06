<div class="space-y-4">
    <div>
        <label class="field-label">Название</label>
        <input type="text" name="name" value="{{e(old('name', $manufacture->name ?? ''))}}" class="field-input" required>
        @error('name') <div class="text-sm text-red-600 mt-1">{{e($message)}}</div> @enderror
    </div>
</div>
