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
    <meta name="description" content="PayFlow is a powerful payroll management system designed to streamline your operations, enhance visibility, and optimize payroll control. Powered by Romansofts."/>
    <meta name="canonical" content="https://payflow.co.tz/demo/sign-in.html">

    {{-- Twitter / OG --}}
    <meta name="twitter:image:src" content="https://payflow.co.tz/static/og.png">
    <meta name="twitter:site" content="@payflow">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="PayFlow: A Powerful Payroll Management System with Responsive and High-Quality UI. Powered by Romansofts.">
    <meta name="twitter:description" content="PayFlow is a comprehensive payroll management solution that comes with a range of features to help you manage your payrolls efficiently. Powered by Romansofts."/>
    <meta property="og:description" content="PayFlow is a powerful payroll management system designed to streamline your operations, enhance visibility, and optimize payroll control. Powered by Romansofts.">

    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">

    <title>@yield('title')</title>

    {{-- ============================================================
         FONTS — preconnect first, then load async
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
     <link href="{{ asset('dist/css/theme-cosmic.css') }}" rel="stylesheet" />

{{-- ============================================================
          INLINE CRITICAL CSS
     ============================================================ --}}
     <style>
         /* ---- Inter font feature settings ---- */
         :root {
             --tblr-font-sans-serif: 'Inter var', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica Neue, sans-serif;
         }

         /* ---- PayFlow brand theme ---- */
         :root, [data-bs-theme=light] {
             --tblr-primary: #4ba600;
             --tblr-primary-rgb: 75, 166, 0;
             --tblr-primary-lt: #edf7e5;
             --tblr-primary-lt-rgb: 237, 247, 229;
             --tblr-primary-dark: #367800;
             --tblr-primary-dark-rgb: 54, 120, 0;

             --tblr-link-color: #4ba600;
             --tblr-link-hover-color: #367800;

             --tblr-blue: #0054a6;
             --tblr-indigo: #4263eb;
             --tblr-purple: #ae3ec9;
             --tblr-pink: #d6336c;
             --tblr-red: #d63939;
             --tblr-orange: #4ba600;
             --tblr-orange-rgb: 75, 166, 0;
             --tblr-orange-dark: #367800;
             --tblr-orange-dark-rgb: 54, 120, 0;
         }
        body { font-feature-settings: "cv03","cv04","cv11"; }
        .form-control:focus { box-shadow: none; }

        /* ---- Compact PayFlow account menu ---- */
        .payflow-user-trigger { min-width: 190px; }
        .payflow-user-meta { line-height: 1.25; }
        .payflow-user-name { color: #111; font-weight: 500; }
        .payflow-user-role, .payflow-user-plan { color: #667382; font-size: .78rem; }
        .payflow-account-menu {
            width: 242px;
            padding: 0;
            overflow: hidden;
            border: 1px solid rgba(17, 17, 17, .08);
            border-radius: 12px;
            box-shadow: 0 14px 34px rgba(17, 17, 17, .12);
        }
        .payflow-account-menu .subscription-summary { padding: 18px 20px 14px; }
        .payflow-account-menu .subscription-label {
            color: #667382; font-size: .68rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase;
        }
        .payflow-account-menu .subscription-value { color: #344054; font-size: .78rem; font-weight: 700; text-transform: uppercase; }
        .payflow-account-menu .menu-actions { padding: 6px 10px 8px; border-top: 1px solid #e6e9ed; }
        .payflow-account-menu .dropdown-item {
            gap: 10px; min-height: 43px; padding: 10px 10px; border-radius: 8px; color: #111; font-size: .94rem;
        }
        .payflow-account-menu .dropdown-item:hover { background: #edf7e5; color: #367800 !important; }
        .payflow-account-menu .dropdown-item-icon { color: #8996a5; margin: 0; }
        .payflow-account-menu .logout-item { color: #d63939; }
        .payflow-account-menu .logout-item:hover { color: #b42318 !important; background: #fff1f0; }

        /* ---- Lord icon alignment ---- */
        lord-icon {
            vertical-align: middle;
            margin-right: 8px;
        }

        /* ---- Search highlight ---- */
        .highlight { background-color: #000000; }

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
        /* white frosted glass over your app content */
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
    .loader-text {
        margin: 0;
        font-size: 13px;
        color: #367800;
        font-weight: 500;
        letter-spacing: 0.02em;
        white-space: nowrap;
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
</style>

<div id="page-loader" class="page-loader">
    <div class="loader-pill">

        <p class="loader-text">making it good just for you</p>
          <div class="loader-dots">
            <span></span><span></span><span></span>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const loader = document.getElementById("page-loader");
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
:root { --tblr-primary:#4ba600; --tblr-primary-rgb:75,166,0; --payflow-green:#4ba600; }
.btn-payflow,.btn-primary { background:#4ba600!important; border-color:#4ba600!important; color:#fff!important; }
.btn-payflow:hover,.btn-primary:hover { background:#367800!important; border-color:#367800!important; }
.text-primary { color:#4ba600!important; } .border-primary { border-color:#4ba600!important; }
body { background-color:#f7f9f5; color:#111; }
</style>
</head>

<body>
    {{-- Theme script must be first in body so there's no flash of wrong theme --}}
    <script src="{{ asset('dist/js/demo-theme.min.js') }}"></script>

    {{-- ============================================================
         PAGE LOADER
    ============================================================ --}}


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
                    <a href="{{ url('/') }}">
                        @php
                            $account  = Auth::check() ? Auth::user()->account ?? null : null;
                            $logoPath = $account && $account->logo
                                ? payflow_asset_url($account->logo, 'accounts/logos')
                                : asset('assets/img/demo/light.svg');
                        @endphp
                        <img src="{{ $logoPath }}"
                             alt="{{ $account->name ?? 'Flashpayroll' }}"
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
                        <a href="#" class="nav-link d-flex lh-1 text-reset p-0 payflow-user-trigger"
                           data-bs-toggle="dropdown"
                           aria-label="Open user menu">
                            @php
                                $user       = Auth::user();
                                $user->loadMissing('account.subscription.plan');
                                $subscription = $user->account?->subscription;
                                $planName = $subscription?->plan?->name
                                    ?? $user->account?->subscription_plan
                                    ?? 'Flow Start';
                                $subscriptionState = $user->account?->status === 'suspended'
                                    ? 'Suspended'
                                    : match ($subscription?->accessState()) {
                                        'active' => 'Active',
                                        'trial' => 'Free trial',
                                        'grace' => 'Grace period',
                                        'read_only' => 'Read only',
                                        default => 'Trial',
                                    };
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

                            <div class="d-none d-xl-block ps-2 payflow-user-meta">
                                <div class="payflow-user-name">{{ $user->name ?? '' }}</div>
                                <div class="payflow-user-role">{{ str($user->getRoleNames()->first() ?? 'User')->snake() }}</div>
                                <div class="payflow-user-plan">Plan: {{ $planName }}</div>
                            </div>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end payflow-account-menu">
                            <div class="subscription-summary">
                                <div class="subscription-label">Subscription</div>
                                <div class="subscription-value">{{ $planName }} · {{ $subscriptionState }}</div>
                            </div>
                            <div class="menu-actions">
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z"/>
                                    <path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/>
                                </svg>
                                {{ __('Account') }}
                            </a>

                            <a href="{{ route('subscriptions.index') }}" class="dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z"/>
                                    <path d="M8 15h8"/><path d="M12 11v8"/><path d="M9 19h6"/>
                                </svg>
                                {{ __('Subscriptions') }}
                            </a>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item logout-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"/>
                                        <path d="M9 12h12l-3 -3"/><path d="M18 15l3 -3"/>
                                    </svg>
                                    {{ __('Logout') }}
                                </button>
                            </form>
                            </div>
                        </div>
                    </div>

                </div>{{-- /.navbar-nav --}}
            </div>{{-- /.container-xl --}}
        </header>

        {{-- ---- SECONDARY NAV (menu items) ---- --}}
        <header class="navbar-expand-md">
            <div class="collapse navbar-collapse" id="navbar-menu">
                <div class="navbar">
                    <div class="container-xl">
                        <ul class="navbar-nav">

                            {{-- Dashboard --}}
                            <li class="nav-item {{ request()->is('dashboard*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('dashboard') }}">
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

                            {{-- Employees --}}
                            <li class="nav-item {{ request()->is('employees*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('employees.index') }}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 7a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/>
                                            <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                            <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">{{ __('Employees') }}</span>
                                </a>
                            </li>

                            {{-- Salaries --}}
                            <li class="nav-item dropdown {{ request()->is('employee-salary*','salary-breakdown*') ? 'active' : '' }}">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M9 14c0 1.657 2.686 3 6 3s6 -1.343 6 -3s-2.686 -3 -6 -3s-6 1.343 -6 3"/>
                                            <path d="M9 14v4c0 1.656 2.686 3 6 3s6 -1.344 6 -3v-4"/>
                                            <path d="M3 6c0 1.072 1.144 2.062 3 2.598s4.144 .536 6 0c1.856 -.536 3 -1.526 3 -2.598c0 -1.072 -1.144 -2.062 -3 -2.598s-4.144 -.536 -6 0c-1.856 .536 -3 1.526 -3 2.598"/>
                                            <path d="M3 6v10c0 .888 .772 1.45 2 2"/>
                                            <path d="M3 11c0 .888 .772 1.45 2 2"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">{{ __('Salaries') }}</span>
                                </a>
                                <div class="dropdown-menu">
                                    <div class="dropdown-menu-columns">
                                        <div class="dropdown-menu-column">
<a class="dropdown-item" href="{{ route('employee-salary.index') }}">
                                                        <lord-icon src="https://cdn.lordicon.com/ynsswhvj.json" trigger="hover" colors="primary:#4ba600" style="width:20px;height:20px"></lord-icon>
                                                        {{ __('Employee Salary') }}
                                                    </a>
                                                    <a class="dropdown-item" href="{{ route('salary-breakdown.index') }}">
                                                        <lord-icon src="https://cdn.lordicon.com/izqdfqdl.json" trigger="hover" colors="primary:#4ba600" state="hover-upload-2" style="width:20px;height:20px"></lord-icon>
                                                        {{ __('Salary Breakdown') }}
                                                    </a>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            {{-- Leaves (Super Admin only) --}}
                            @hasanyrole('Super Admin|Account Owner|Admin')
                            <li class="nav-item dropdown {{ request()->is('leave-applications*') ? 'active' : '' }}">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M13 12v.01"/>
                                            <path d="M3 21h18"/>
                                            <path d="M5 21v-16a2 2 0 0 1 2 -2h7.5m2.5 10.5v7.5"/>
                                            <path d="M14 7h7m-3 -3l3 3l-3 3"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">{{ __('Leaves') }}</span>
                                </a>
                                <div class="dropdown-menu">
                                    <div class="dropdown-menu-columns">
                                        <div class="dropdown-menu-column">
                                            <a class="dropdown-item" href="{{ route('leave-applications.index') }}">
                                                <lord-icon src="https://cdn.lordicon.com/kydcudfv.json" trigger="hover" colors="primary:#4ba600" state="hover-file-2" style="width:20px;height:20px"></lord-icon>
                                                {{ __('All') }}
                                            </a>
                                            <a class="dropdown-item" href="{{ route('leave-applications.create') }}">
                                                <lord-icon src="https://cdn.lordicon.com/ucjqqgja.json" trigger="hover" colors="primary:#4ba600" state="hover-upload-2" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Create') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            @endhasanyrole

                            {{-- Pages dropdown --}}
                            <li class="nav-item dropdown {{ request()->is('loans*','customers*','overtime*','attendance*','stock*','budgets*','gamification*','salary-advances*','ads*') ? 'active' : '' }}">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M8 4m0 2a2 2 0 0 1 2 -2h8a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-8a2 2 0 0 1 -2 -2z"/>
                                            <path d="M16 16v2a2 2 0 0 1 -2 2h-8a2 2 0 0 1 -2 -2v-8a2 2 0 0 1 2 -2h2"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">{{ __('People & Time') }}</span>
                                </a>
                                <div class="dropdown-menu">
                                    <div class="dropdown-menu-columns">
                                        <div class="dropdown-menu-column">
                                            <a class="dropdown-item" href="{{ route('salary-advances.index') }}">
                                                <lord-icon src="https://cdn.lordicon.com/erxuunyq.json" trigger="hover" colors="primary:#4ba600" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Salary Advance') }}
                                            </a>
                                            @hasanyrole('Super Admin|Account Owner|Admin')
                                            <a class="dropdown-item" href="{{ route('loans.index') }}">
                                                <lord-icon src="https://cdn.lordicon.com/hnzvpwtz.json" trigger="hover" state="morph-card" colors="primary:#4ba600" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Loan Application') }}
                                            </a>
                                            @endhasanyrole
                                            <a class="dropdown-item" href="{{ route('attendance.index') }}">
                                                <lord-icon src="https://cdn.lordicon.com/azemaxsk.json" trigger="hover" colors="primary:#4ba600" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Attendance') }}
                                            </a>
                                            @if(auth()->user()->account->shifts_enabled)
                                            <a class="dropdown-item" href="{{ route('employee-shifts.all') }}">
                                                <lord-icon src="https://cdn.lordicon.com/jqisugjj.json" trigger="hover" colors="primary:#4ba600" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Shift Schedule') }}
                                            </a>
                                            @endif
                                            <a class="dropdown-item" href="{{ route('overtime.index') }}">
                                                <lord-icon src="https://cdn.lordicon.com/kiqyrejq.json" trigger="hover" colors="primary:#4ba600" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Overtimes') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            {{-- Payrun --}}
                            <li class="nav-item dropdown {{ request()->is('payslip-manager*','payroll*','payslip-templates*') ? 'active' : '' }}">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12"/>
                                            <path d="M20 12v4h-4a2 2 0 0 1 0 -4h4"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">{{ __('Payrun') }}</span>
                                </a>
                                <div class="dropdown-menu">
                                    <div class="dropdown-menu-columns">
                                        <div class="dropdown-menu-column">
                                            <a class="dropdown-item" href="{{ route('payroll.index') }}">
                                                <lord-icon src="https://cdn.lordicon.com/lbeordmv.json" trigger="morph" state="morph-pie-chart" colors="primary:#4ba600" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Process Payroll') }}
                                            </a>
                                            <a class="dropdown-item" href="{{ route('payslip-manager.index') }}">
                                                <lord-icon src="https://cdn.lordicon.com/xuoapdes.json" trigger="morph" state="morph-pie-chart" colors="primary:#4ba600" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Pay Slips') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            {{-- Reports --}}
                            <li class="nav-item {{ request()->is('reports*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('reports.dashboard') }}">
        <span class="nav-link-icon d-md-none d-lg-inline-block">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M10 3.2a9 9 0 1 0 10.8 10.8a1 1 0 0 0 -1 -1h-6.8a2 2 0 0 1 -2 -2v-7a.9 .9 0 0 0 -1 -.8"/>
                <path d="M15 3.5a9 9 0 0 1 5.5 5.5h-4.5a1 1 0 0 1 -1 -1v-4.5"/>
            </svg>
        </span>
        <span class="nav-link-title">{{ __('Reports') }}</span>
    </a>
</li>

                            {{-- Settings --}}
                            <li class="nav-item dropdown {{ request()->is('users*','departments*','positions*','leave-types*','salary-components*','deductions*','contributions*') ? 'active' : '' }}">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z"/>
                                            <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">{{ __('Settings') }}</span>
                                </a>
                                <div class="dropdown-menu">
                                    <div class="dropdown-menu-columns">
                                        <div class="dropdown-menu-column">
                                            <a class="dropdown-item" href="{{ route('departments.index') }}">
                                                <lord-icon src="https://cdn.lordicon.com/xwjogtno.json" trigger="hover" colors="primary:#4ba600" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Departments') }}
                                            </a>
                                            <a class="dropdown-item" href="{{ route('positions.index') }}">
                                                <lord-icon src="https://cdn.lordicon.com/nlwjzoij.json" trigger="hover" colors="primary:#4ba600" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Positions') }}
                                            </a>
                                            <a class="dropdown-item" href="{{ route('salary-components.index') }}">
                                                <lord-icon src="https://cdn.lordicon.com/ahudpsun.json" trigger="hover" colors="primary:#4ba600" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Salary Components') }}
                                            </a>
                                            <a class="dropdown-item" href="{{ route('leave-types.index') }}">
                                                <lord-icon src="https://cdn.lordicon.com/qlpudrww.json" trigger="hover" colors="primary:#4ba600" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Leave Policies') }}
                                            </a>
                                            @if(auth()->user()->account->shifts_enabled)
                                            <a class="dropdown-item" href="{{ route('shifts.index') }}">
                                                <lord-icon src="https://cdn.lordicon.com/zzodbdoh.json" trigger="hover" colors="primary:#4ba600" style="width:20px;height:20px"></lord-icon>
                                                {{ __('Shifts') }}
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </li>

                            {{-- Language --}}
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M4 5h7"/><path d="M7 4c0 4.846 0 7 .5 8"/>
                                            <path d="M10 8.5c0 2.286 -2 4.5 -3.5 4.5s-2.5 -1.135 -2.5 -2c0 -2 1 -3 3 -3s5 .57 5 2.857c0 1.524 -.667 2.571 -2 3.143"/>
                                            <path d="M12 20l4 -9l4 9"/><path d="M19.1 18h-6.2"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">{{ __('Language') }}</span>
                                </a>
                                <div class="dropdown-menu">
                                    <div class="dropdown-menu-columns">
                                        <div class="dropdown-menu-column">
                                            <a class="dropdown-item" href="{{ route('change-locale', 'en') }}">{{ __('English') }}</a>
                                            <a class="dropdown-item" href="{{ route('change-locale', 'sw') }}">{{ __('Swahili') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            {{-- Global search --}}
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
                                               aria-label="{{ __('Search in website') }}">
                                    </div>
                                </form>
                            </li>

                        </ul>{{-- /.navbar-nav --}}
                    </div>{{-- /.container-xl --}}
                </div>
            </div>
        </header>

        {{-- ============================================================
             PAGE CONTENT
        ============================================================ --}}
        <div class="page-wrapper">
            <div class="container-xl pt-3">
                @include('components.system-announcement')
                @include('components.alert')
            </div>
            <div>
                @yield('content')
                @yield('finassist')
                @yield('Debts')
                @yield('rsmplay')
                @yield('stocktrans')
                @yield('Damage')
                @yield('matumizi')
                @yield('budget')
                @yield('report')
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
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>{{-- /.page-wrapper --}}

    </div>{{-- /#main-content --}}

    {{-- ============================================================
         SCRIPTS — all deferred / at bottom
    ============================================================ --}}

    {{-- Lord icons — deferred so it never blocks render --}}
    <script src="https://cdn.lordicon.com/lordicon.js" defer></script>

    {{-- Page-specific libraries --}}
    @stack('page-libraries')

    {{-- Tabler core — deferred --}}
    <script src="{{ asset('dist/js/tabler.min.js') }}" defer></script>
    <script src="{{ asset('dist/js/demo.min.js') }}" defer></script>

    {{-- Page-specific scripts --}}
    @stack('page-scripts')

    @livewireScripts

    <script>
    // ================================================================
    // PAGE LOADER
    // Waits for window load (all assets done) then fades out the loader
    // ================================================================
    // (function () {
    //     var loader  = document.getElementById('page-loader');
    //     var content = document.getElementById('main-content');

    //     function hideLoader() {
    //         content.classList.add('content-ready');
    //         loader.classList.add('loader-hidden');
    //     }

    //     // window 'load' fires after ALL resources are fetched —
    //     // safer than DOMContentLoaded which fires before images/CSS
    //     if (document.readyState === 'complete') {
    //         // Already loaded (e.g. back/forward cache)
    //         hideLoader();
    //     } else {
    //         window.addEventListener('load', function () {
    //             // Small grace period so Tabler can init first
    //             setTimeout(hideLoader, 250);
    //         });
    //     }

    //     // Absolute safety net — never leave loader stuck forever
    //     setTimeout(hideLoader, 5000);
    // })();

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

                // Remove old highlights first
                wrapper.querySelectorAll('.highlight').forEach(function (el) {
                    el.classList.remove('highlight');
                });

                if (!q) return;

                // Only highlight direct text-bearing elements, not containers
                wrapper.querySelectorAll('td, th, h1, h2, h3, h4, h5, p, span, a, label').forEach(function (el) {
                    if (el.childElementCount === 0 && el.textContent.toLowerCase().includes(q)) {
                        el.classList.add('highlight');
                    }
                });
            }, 250); // debounce 250ms
        });
    })();

    // ================================================================
    // NOTIFICATION HELPERS
    // ================================================================
    function markAllAsRead() {
        fetch('/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
        })
        .then(function (r) { return r.json(); })
        .then(function (data) { if (data.message) location.reload(); });
    }

    function markNotificationAsRead(notificationId) {
        fetch('/notifications/' + notificationId + '/read', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
        })
        .then(function (r) { return r.json(); })
        .then(function (data) { if (data.message) location.reload(); });
    }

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

    // ================================================================
    // PWA INSTALL PROMPT
    // ================================================================
    var deferredPrompt;
    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        deferredPrompt = e;
        var btn = document.getElementById('install-button');
        if (btn) btn.style.display = 'block';
    });

    var installBtn = document.getElementById('install-button');
    if (installBtn) {
        installBtn.addEventListener('click', function () {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            deferredPrompt.userChoice.then(function (result) {
                console.log('Install prompt result:', result.outcome);
                deferredPrompt = null;
            });
        });
    }
    </script>

</body>
</html>
