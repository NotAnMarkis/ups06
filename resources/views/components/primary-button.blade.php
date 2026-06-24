<button {{e($attributes->merge(['type' => 'submit', 'class' => 'btn-brand']))}}>
    {{e($slot)}}
</button>
