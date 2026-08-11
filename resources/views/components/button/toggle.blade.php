{{-- resources/views/components/button/toggle.blade.php --}}
@props([
    'active' => false,
    'onclick' => null,
])

<button
    type="button"
    {{ $attributes->class([
        'btn btn-sm btn-icon',
        $active ? 'btn-warning' : 'btn-success'
    ]) }}
    @if($onclick) onclick="{{ $onclick }}" @endif
>
    @if($active)
        <!-- Pause icon (Tabler style) -->
        <svg xmlns="http://www.w3.org/2000/svg"
             class="icon icon-sm icon-thick" width="24" height="24"
             viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
             fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <rect x="6" y="5" width="4" height="14" rx="1" />
            <rect x="14" y="5" width="4" height="14" rx="1" />
        </svg>
    @else
        <!-- Play icon (Tabler style) -->
        <svg xmlns="http://www.w3.org/2000/svg"
             class="icon icon-sm icon-thick" width="24" height="24"
             viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
             fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M7 4v16l13 -8z" />
        </svg>
    @endif
</button>
