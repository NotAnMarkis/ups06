@props(['value'])
<label <?php echo e($attributes); ?> class="field-label">
    <?php echo e($value ?? $slot); ?>
</label>
