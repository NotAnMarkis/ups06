@props(['disabled' => false])
<input {{e($disabled ? 'disabled' : '')}} {{e($attributes->merge(['class' => 'field-input']))}}>
