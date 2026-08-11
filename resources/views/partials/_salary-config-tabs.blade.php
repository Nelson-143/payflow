<div class="card-header">
    {{-- Page Title --}}
    <div>
        <h3 class="card-title">
            @if(request()->routeIs('salary-components.index'))
                {{ __('Salary Components') }}
            @elseif(request()->routeIs('contributions.index'))
                {{ __('Contributions Setup') }}
            @elseif(request()->routeIs('deductions.index'))
                {{ __('Deductions Setup') }}
            @endif
        </h3>
        <div class="text-muted mt-1 small">
            @if(request()->routeIs('salary-components.index'))
                {{ __('Define basic salary and allowances for your organization') }}
            @elseif(request()->routeIs('contributions.index'))
                {{ __('Configure employer and employee contribution rules') }}
            @elseif(request()->routeIs('deductions.index'))
                {{ __('Manage statutory and voluntary deduction rules') }}
            @endif
        </div>
    </div>

    {{-- Modern Tab Navigation --}}
    <div class="card-actions">
        <ul class="nav salary-config-tabs">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('salary-components.index') ? 'active' : '' }}"
                   href="{{ route('salary-components.index') }}">
                    <lord-icon src="https://cdn.lordicon.com/ahudpsun.json" trigger="hover"></lord-icon>
                    <span>{{ __('Components') }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('contributions.index') ? 'active' : '' }}"
                   href="{{ route('contributions.index') }}">
                    <lord-icon src="https://cdn.lordicon.com/pifrkiko.json" trigger="hover"></lord-icon>
                    <span>{{ __('Contributions') }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('deductions.index') ? 'active' : '' }}"
                   href="{{ route('deductions.index') }}">
                    <lord-icon src="https://cdn.lordicon.com/aceczzap.json" trigger="hover"></lord-icon>
                    <span>{{ __('Deductions') }}</span>
                </a>
            </li>
        </ul>
    </div>
</div>

{{-- Contextual Action Bar --}}
<div class="card-header border-top-0 pt-0">
    <div class="card-actions">
        @if(request()->routeIs('salary-components.index'))
            <!-- <a href="{{ route('salary-components.create') }}" class="btn btn-primary"> -->
                <!-- <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                {{ __('Add Component') }} -->
            </a>
        @elseif(request()->routeIs('contributions.index'))
            <!-- <a href="{{ route('contributions.create') }}" class="btn" style="background:#4ba600;border-color:#4ba600;color:white;"> -->
                <!-- <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
               {{ __('Add Contribution') }} -->
            </a>
        @elseif(request()->routeIs('deductions.index'))
            <!-- <a href="{{ route('deductions.create') }}" class="btn" style="background:#4ba600;border-color:#4ba600;color:white;"> -->
                <!-- <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                {{ __('Add Deduction') }} -->
            </a>
        @endif
    </div>
</div>
