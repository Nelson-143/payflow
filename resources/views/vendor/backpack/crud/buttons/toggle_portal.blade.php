{{-- resources/views/vendor/backpack/crud/buttons/toggle_portal.blade.php --}}
@if($entry->portal_enabled)
    <a href="{{ url(config('backpack.base.route_prefix', 'admin') . '/account-portal/disable/' . $entry->id) }}"
       class="btn btn-sm btn-danger"
       onclick="return confirm('{{ __('Disable portal access for this account? Employees will lose access.') }}')">
        <i class="la la-ban"></i> {{ __('Disable Portal') }}
    </a>
@else
    <a href="{{ url(config('backpack.base.route_prefix', 'admin') . '/account-portal/enable/' . $entry->id) }}"
       class="btn btn-sm btn-success"
       onclick="return confirm('{{ __('Enable portal access for this account? They can then create employee user accounts.') }}')">
        <i class="la la-check-circle"></i> {{ __('Enable Portal') }}
    </a>
@endif
