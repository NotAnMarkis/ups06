@props(['disabled' => false])
<input <?php echo e($disabled ? 'disabled' : ''); ?> <?php echo e($attributes->merge(['class' => 'field-input'])); ?>>
