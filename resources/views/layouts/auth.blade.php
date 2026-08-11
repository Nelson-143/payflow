<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <link rel="manifest" href="/manifest.json">
        <meta name="theme-color" content="#4ba600">
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
        <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>PayFlow</title>
        {{-- <script defer data-api="/stats/api/event" data-domain="preview.tabler.io" src="{{ asset('stats/js/script.js') }}"></script> --}}
        <meta name="msapplication-TileColor" content="#4ba600">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="HandheldFriendly" content="True">
        <meta name="MobileOptimized" content="320">
        <link rel="icon" href="{{ asset('favicon.png') }}" type="image/x-icon">
        <meta name="description" content="PayFlow Management System - A secure and efficient platform for managing employee payrolls.">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="PayFlow Management System">
        <meta name="twitter:description" content="Secure and efficient payroll management system for managing employee payrolls.">
        <meta property="og:title" content="PayFlow Management System">
        <meta property="og:description" content="A secure and efficient platform for managing employee payrolls.">
        <meta property="og:type" content="website">
        <!-- CSS files -->
        <link href="{{ asset('dist/css/tabler.min.css') }}" rel="stylesheet"/>
        <link href="{{ asset('dist/css/tabler-flags.min.css') }}" rel="stylesheet"/>
        <link href="{{ asset('dist/css/tabler-payments.min.css') }}" rel="stylesheet"/>
        <link href="{{ asset('dist/css/tabler-vendors.min.css') }}" rel="stylesheet"/>
        <link href="{{ asset('dist/css/demo.min.css') }}" rel="stylesheet"/>
        <link href="{{ asset('dist/css/theme-cosmic.css') }}" rel="stylesheet"/>
        <style>
            @import url('https://rsms.me/inter/inter.css');
            :root {
                --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
                --tblr-primary: #4ba600;
                --tblr-primary-rgb: 75, 166, 0;
                --tblr-primary-dark: #367800;
                --tblr-link-color: #4ba600;
                --tblr-link-hover-color: #367800;
            }
            body {
                font-feature-settings: "cv03", "cv04", "cv11";
                background: #fff;
            }
        </style>
        @stack('page-styles')
    </head>
    <body class="d-flex flex-column">
        <script src="{{ asset('dist/js/demo-theme.min.js') }}"></script>

        <div class="page page-center">
            <div class="container container-tight py-4">
                <div class="text-center mb-4">
    <a href="{{ url('/') }}" class="navbar-brand navbar-brand-autodark">
        <img src="{{ asset('assets/img/logo.png') }}" style="width: 200px; height: auto;" alt="PayFlow — Powered by Romansofts" class="navbar-brand-image">
    </a>
</div>

                @include('components.alert')

                @if (session('status'))
                    <div class="alert alert-info alert-dismissible" role="alert">
                        <h3 class="mb-1">Success</h3>
                        <p>{{ session('status') }}</p>

                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

        <!-- Libs JS -->
        <!-- Tabler Core -->
        <script src="{{ asset('dist/js/tabler.min.js') }}" defer></script>
        <script src="{{ asset('dist/js/demo.min.js') }}" defer></script>
        @stack('page-scripts')
    </body>
</html>
