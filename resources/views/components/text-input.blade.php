@props(['disabled' => false])

<input @disabled($disabled) <?php echo $attributes->merge(['class' => 'field-input']); ?>>
