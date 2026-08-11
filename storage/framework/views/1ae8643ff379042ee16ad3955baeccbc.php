
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'active' => false,
    'onclick' => null,
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'active' => false,
    'onclick' => null,
]); ?>
<?php foreach (array_filter(([
    'active' => false,
    'onclick' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<button
    type="button"
    <?php echo e($attributes->class([
        'btn btn-sm btn-icon',
        $active ? 'btn-warning' : 'btn-success'
    ])); ?>

    <?php if($onclick): ?> onclick="<?php echo e($onclick); ?>" <?php endif; ?>
>
    <?php if($active): ?>
        <!-- Pause icon (Tabler style) -->
        <svg xmlns="http://www.w3.org/2000/svg"
             class="icon icon-sm icon-thick" width="24" height="24"
             viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
             fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <rect x="6" y="5" width="4" height="14" rx="1" />
            <rect x="14" y="5" width="4" height="14" rx="1" />
        </svg>
    <?php else: ?>
        <!-- Play icon (Tabler style) -->
        <svg xmlns="http://www.w3.org/2000/svg"
             class="icon icon-sm icon-thick" width="24" height="24"
             viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
             fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M7 4v16l13 -8z" />
        </svg>
    <?php endif; ?>
</button>
<?php /**PATH C:\rstoresV1R\payflow\resources\views\components\button\toggle.blade.php ENDPATH**/ ?>