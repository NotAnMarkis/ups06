@props(['value'])
<label {{e($attributes)}} class="field-label">
    {{e($value ?? $slot)}}
</label>
