{{-- resources/views/layouts/portal.blade.php --}}
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    {{-- ============================================================
         META & PWA
    ============================================================ --}}
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4ba600">
    <meta name="description" content="PayFlow Employee Portal — view your payslips, attendance, leave, and more."/>

    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">

    <title>@yield('title', 'Employee Portal') —Portal</title>

    {{-- ============================================================
         FONTS
    ============================================================ --}}
    <link rel="preconnect" href="https://rsms.me" crossorigin>
    <link rel="preload" as="style" href="https://rsms.me/inter/inter.css" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://rsms.me/inter/inter.css"></noscript>

    {{-- ============================================================
         CSS — Tabler (critical, loaded sync)
    ============================================================ --}}
    <link href="{{ asset('dist/css/tabler.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('dist/css/tabler-flags.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('dist/css/tabler-payments.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('dist/css/tabler-vendors.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('dist/css/demo.min.css') }}" rel="stylesheet" />

    {{-- ============================================================
         INLINE CRITICAL CSS
    ============================================================ --}}
    <style>
        /* ---- Inter font feature settings ---- */
        :root {
            --tblr-font-sans-serif: 'Inter var', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica Neue, sans-serif;
        }
        body { font-feature-settings: "cv03","cv04","cv11"; }
        .form-control:focus { box-shadow: none; }

        /* ---- Lord icon alignment ---- */
        lord-icon {
            vertical-align: middle;
            margin-right: 8px;
        }

        /* ---- Search highlight ---- */
        .highlight { background-color: #edf7e5; }

        /* ============================================================
           PAGE LOADER — PayFlow green accent
        ============================================================ */
        .page-loader {
            display: flex;
            align-items: center;
            justify-content: center;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            z-index: 9999;
            transition: opacity 0.4s ease, visibility 0.4s ease;
        }
        .page-loader.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
        .loader-pill {
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 999px;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .loader-dots {
            display: flex;
            gap: 6px;
            align-items: center;
        }
        .loader-dots span {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #4ba600;
            display: inline-block;
            animation: dotBounce 1.3s ease-in-out infinite;
        }
        .loader-dots span:nth-child(2) { animation-delay: 0.2s; }
        .loader-dots span:nth-child(3) { animation-delay: 0.4s; }
        @keyframes dotBounce {
            0%, 80%, 100% { transform: translateY(0); opacity: 0.3; }
            40%            { transform: translateY(-6px); opacity: 1; }
        }
        .loader-text {
            margin: 0;
            font-size: 13px;
            color: #4ba600;
            font-weight: 500;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        /* ---- Portal badge on avatar area ---- */
        .portal-badge {
            display: inline-block;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            background: rgba(75,166,0,0.15);
            color: #4ba600;
            border-radius: 4px;
            padding: 1px 5px;
            margin-left: 4px;
            vertical-align: middle;
        }
    </style>

    <div id="page-loader" class="page-loader">
        <div class="loader-pill">
            <p class="loader-text">loading your portal</p>
            <div class="loader-dots">
                <span></span><span></span><span></span>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const loader  = document.getElementById("page-loader");
            const content = document.getElementById("main-content");
            setTimeout(() => {
                loader.classList.add("hidden");
                content.classList.remove("hidden");
                if (window.Tabler) Tabler.init();
            }, 50);
        });
    </script>

    {{-- Page-specific styles --}}
    @stack('page-styles')
    @livewireStyles
<style>
:root {
    --tblr-primary:#4ba600; --tblr-primary-rgb:75,166,0;
    --tblr-warning:#4ba600; --tblr-warning-rgb:75,166,0;
    --tblr-orange:#4ba600; --tblr-orange-rgb:75,166,0;
}
.btn-primary { background:#4ba600!important; border-color:#4ba600!important; }
.btn-primary:hover, .btn-orange:hover { background:#367800!important; border-color:#367800!important; }
.btn-orange, .bg-warning, .bg-orange { background:#4ba600!important; color:#fff!important; }
.btn-outline-orange, .btn-outline-warning { color:#4ba600!important; border-color:#4ba600!important; background:transparent!important; }
.btn-outline-orange:hover, .btn-outline-warning:hover { color:#fff!important; background:#4ba600!important; }
.text-primary, .text-warning, .text-orange { color:#4ba600!important; }
.badge-pending, .badge-processing, .badge-late, .badge-leave,
.stat-icon-wrap.amber, .bg-warning-lt, .bg-orange-lt { background:rgba(75,166,0,.12)!important; color:#367800!important; }
.table tbody tr:hover { background:rgba(75,166,0,.04)!important; }
[style*="color:#EF9F27"], [style*="color: #EF9F27"] { color:#4ba600!important; }
[style*="background:#EF9F27"], [style*="background: #EF9F27"] { background:#4ba600!important; }
[style*="background:rgba(239,159,39"], [style*="background: rgba(239,159,39"] { background:rgba(75,166,0,.12)!important; }
[style*="border-color:#EF9F27"], [style*="border-color: #EF9F27"] { border-color:#4ba600!important; }
body { background-color:#f7f9f5; color:#111; }
</style>
</head>

<body>
    {{-- Theme script must be first in body --}}
    <script src="{{ asset('dist/js/demo-theme.min.js') }}"></script>

    {{-- ============================================================
         EMAIL VERIFICATION BANNER
    ============================================================ --}}
    @if (auth()->check() && !auth()->user()->hasVerifiedEmail())
        <div class="alert alert-warning alert-dismissible m-0" role="alert">
            Please verify your email address. We sent a link to
            <strong>{{ auth()->user()->email }}</strong>.
            <form action="{{ route('verification.resend') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-link alert-link p-0 align-baseline">
                    Resend verification email
                </button>
            </form>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ============================================================
         MAIN APP WRAPPER
    ============================================================ --}}
    <div class="page" id="main-content">

        {{-- ---- TOP NAVBAR ---- --}}
        <header class="navbar navbar-expand-md d-print-none">
            <div class="container-xl">

                <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbar-menu"
                    aria-controls="navbar-menu"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                {{-- Brand / Logo --}}
                <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
                    <a href="{{ route('portal.dashboard') }}">
                        @php
                            $account  = Auth::check() ? Auth::user()->account ?? null : null;
                            $logoPath = $account && $account->logo
                                ? payflow_asset_url($account->logo, 'accounts/logos')
                                : asset('assets/img/demo/light.svg');
                        @endphp
                        <img src="{{ $logoPath }}"
                             alt="{{ $account->name ?? 'PayFlow' }}"
                             class="navbar-brand-image"
                             id="navbar-logo"
                             width="90"
                             height="40"
                             style="object-fit: contain;"
                             loading="eager">
                    </a>
                </h1>

                {{-- Right-side nav items --}}
                <div class="navbar-nav flex-row order-md-last">

                    {{-- Dark / Light toggle --}}
                    <div class="d-none d-md-flex">
                        <a href="?theme=dark"
                           class="nav-link px-0 hide-theme-dark"
                           title="Enable dark mode"
                           data-bs-toggle="tooltip"
                           data-bs-placement="bottom">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z"/>
                            </svg>
                        </a>
                        <a href="?theme=light"
                           class="nav-link px-0 hide-theme-light"
                           title="Enable light mode"
                           data-bs-toggle="tooltip"
                           data-bs-placement="bottom">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/>
                                <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7"/>
                            </svg>
                        </a>
                    </div>

                    {{-- User avatar + dropdown --}}
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 text-reset p-0"
                           data-bs-toggle="dropdown"
                           aria-label="Open user menu">
                            @php
                                $user       = Auth::user();
                                $avatarPath = payflow_asset_url($user->photo, 'profile');
                                $initials   = strtoupper(
                                    substr($user->name, 0, 1) .
                                    (str_contains($user->name, ' ')
                                        ? substr($user->name, strpos($user->name, ' ') + 1, 1)
                                        : '')
                                );
                            @endphp

                            @if($avatarPath)
                                <span class="avatar avatar-rounded"
                                      id="user-avatar"
                                      style="background-image:url('{{ $avatarPath }}');background-size:cover;background-position:center;">
                                </span>
                            @else
                                <span class="avatar avatar-rounded bg-primary-lt text-primary" id="user-avatar">
                                    {{ $initials }}
                                </span>
                            @endif

                            <div class="d-none d-xl-block ps-2">
                                {{ $user->name ?? '' }}
                                <div class="mt-1 small text-muted">
                                    Employee
                                    <span class="portal-badge">Portal</span>
                                </div>
                            </div>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end">
                            <a href="{{ route('portal.profile') }}" class="dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                    <path d="M12 10m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/>
                                    <path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855"/>
                                </svg>
                                My Profile
                            </a>
                            <a href="{{ route('portal.salary-breakdown') }}" class="dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M3 12l3 0"/><path d="M12 3l0 3"/><path d="M7.8 7.8l-2.1 -2.1"/>
                                    <path d="M16.2 7.8l2.1 -2.1"/><path d="M7.8 16.2l-2.1 2.1"/>
                                    <path d="M12 12l9 3l-4 2l-2 4l-3 -9"/>
                                </svg>
                                Salary Breakdown
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"/>
                                        <path d="M9 12h12l-3 -3"/><path d="M18 15l3 -3"/>
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>

                </div>{{-- /.navbar-nav --}}
            </div>{{-- /.container-xl --}}
        </header>

        {{-- ---- SECONDARY NAV (portal menu items) ---- --}}
        <header class="navbar-expand-md">
            <div class="collapse navbar-collapse" id="navbar-menu">
                <div class="navbar">
                    <div class="container-xl">
                        <ul class="navbar-nav">

                            {{-- Dashboard --}}
                            <li class="nav-item {{ request()->routeIs('portal.dashboard') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('portal.dashboard') }}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 12l-2 0l9 -9l9 9l-2 0"/>
                                            <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/>
                                            <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">{{ __('Dashboard') }}</span>
                                </a>
                            </li>

                            {{-- My Profile --}}
                            <li class="nav-item {{ request()->routeIs('portal.profile') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('portal.profile') }}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                            <path d="M12 10m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/>
                                            <path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">{{ __('My Profile') }}</span>
                                </a>
                            </li>

                            {{-- Salary (dropdown) --}}
                            <li class="nav-item dropdown {{ request()->routeIs('portal.salary-breakdown') ? 'active' : '' }}">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M9 14c0 1.657 2.686 3 6 3s6 -1.343 6 -3s-2.686 -3 -6 -3s-6 1.343 -6 3"/>
                                            <path d="M9 14v4c0 1.656 2.686 3 6 3s6 -1.344 6 -3v-4"/>
                                            <path d="M3 6c0 1.072 1.144 2.062 3 2.598s4.144 .536 6 0c1.856 -.536 3 -1.526 3 -2.598c0 -1.072 -1.144 -2.062 -3 -2.598s-4.144 -.536 -6 0c-1.856 .536 -3 1.526 -3 2.598"/>
                                            <path d="M3 6v10c0 .888 .772 1.45 2 2"/><path d="M3 11c0 .888 .772 1.45 2 2"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">{{ __('Salary') }}</span>
                                </a>
                                <div class="dropdown-menu">
                                    <div class="dropdown-menu-columns">
                                        <div class="dropdown-menu-column">
                                            <a class="dropdown-item" href="{{ route('portal.salary-breakdown') }}">
                                                <lord-icon src="https://cdn.lordicon.com/izqdfqdl.json" trigger="hover" colors="primary:#4ba600" state="hover-upload-2" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Salary Breakdown') }}
                                            </a>
                                            <a class="dropdown-item" href="{{ route('portal.payslips') }}">
                                                <lord-icon src="https://cdn.lordicon.com/xuoapdes.json" trigger="morph" state="morph-pie-chart" colors="primary:#4ba600" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Payslips') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            {{-- Attendance --}}
                            <li class="nav-item {{ request()->routeIs('portal.attendance') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('portal.attendance') }}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M11.5 17h-7.5a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v6"/>
                                            <path d="M16 3v4"/><path d="M8 3v4"/><path d="M4 11h16"/>
                                            <path d="M15 19l2 2l4 -4"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">{{ __('Attendance') }}</span>
                                </a>
                            </li>

                            {{-- Leave Requests --}}
                            <li class="nav-item {{ request()->routeIs('portal.leave-requests') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('portal.leave-requests') }}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M13 12v.01"/>
                                            <path d="M3 21h18"/>
                                            <path d="M5 21v-16a2 2 0 0 1 2 -2h7.5m2.5 10.5v7.5"/>
                                            <path d="M14 7h7m-3 -3l3 3l-3 3"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">{{ __('Leave Requests') }}</span>
                                </a>
                            </li>

                            {{-- Loans --}}
                            <li class="nav-item {{ request()->routeIs('portal.loans') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('portal.loans') }}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M3 6m0 3a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v6a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3z"/>
                                            <path d="M3 10l18 0"/><path d="M7 15l.01 0"/><path d="M11 15l2 0"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">{{ __('My Loans') }}</span>
                                </a>
                            </li>

                            {{-- Global search (right-aligned) --}}
                            <li class="nav-item ms-md-auto">
                                <form action="" method="get" autocomplete="off" novalidate>
                                    <div class="input-icon">
                                        <span class="input-icon-addon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/>
                                                <path d="M21 21l-6 -6"/>
                                            </svg>
                                        </span>
                                        <input type="text" id="global-search" name="search"
                                               class="form-control"
                                               placeholder="{{ __('Search…') }}"
                                               aria-label="{{ __('Search in portal') }}">
                                    </div>
                                </form>
                            </li>

                        </ul>{{-- /.navbar-nav --}}
                    </div>{{-- /.container-xl --}}
                </div>
            </div>
        </header>

        {{-- ============================================================
             FLASH MESSAGES
        ============================================================ --}}
        @if(session('success') || session('error'))
            <div class="container-xl pt-3">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                            <path d="M9 12l2 2l4 -4"/>
                        </svg>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                            <path d="M12 8l0 4"/><path d="M12 16l.01 0"/>
                        </svg>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
        @endif

        {{-- ============================================================
             PAGE CONTENT
        ============================================================ --}}
        <div class="page-wrapper">
            <div>
                @yield('content')
            </div>

            <footer class="footer footer-transparent d-print-none">
                <div class="container-xl">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    Copyright &copy; {{ now()->year }}
                                    <a href="https://romansofts.co.tz" class="link-secondary">PayFlow · Powered by Romansofts</a>
                                </li>
                                <li class="list-inline-item text-muted">
                                    Employee Portal v1.0
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>{{-- /.page-wrapper --}}

    </div>{{-- /#main-content --}}

    {{-- ============================================================
         SCRIPTS — deferred / at bottom
    ============================================================ --}}
    <script src="https://cdn.lordicon.com/lordicon.js" defer></script>

    @stack('page-libraries')

    <script src="{{ asset('dist/js/tabler.min.js') }}" defer></script>
    <script src="{{ asset('dist/js/demo.min.js') }}" defer></script>

    @stack('page-scripts')

    @livewireScripts

    <script>
    // ================================================================
    // GLOBAL SEARCH (lightweight highlight)
    // ================================================================
    (function () {
        var input = document.getElementById('global-search');
        if (!input) return;

        var timer;
        input.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(function () {
                var q = input.value.trim().toLowerCase();
                var wrapper = document.querySelector('.page-wrapper');
                if (!wrapper) return;

                wrapper.querySelectorAll('.highlight').forEach(function (el) {
                    el.classList.remove('highlight');
                });

                if (!q) return;

                wrapper.querySelectorAll('td, th, h1, h2, h3, h4, h5, p, span, a, label').forEach(function (el) {
                    if (el.childElementCount === 0 && el.textContent.toLowerCase().includes(q)) {
                        el.classList.add('highlight');
                    }
                });
            }, 250);
        });
    })();

    // ================================================================
    // SERVICE WORKER (PWA)
    // ================================================================
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('{{ asset('service-worker.js') }}')
                .then(function (reg) { console.log('SW registered:', reg.scope); })
                .catch(function (err) { console.error('SW failed:', err); });
        });
    }
    </script>

</body>
</html>
