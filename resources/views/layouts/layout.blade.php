<!DOCTYPE html>
<html lang="en">
<head>
    <base href="{{ url('/') }}" />
    <title>@yield('title') {{ env('APP_NAME') }}</title>
    <meta charset="utf-8" />
    <meta name="token" content="{{ csrf_token() }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @stack('css_plugins')
    <link href="{{ asset('assets_admin/plugins/custom/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets_admin/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets_admin/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets_admin/css/custom.css') }}" rel="stylesheet" type="text/css" />
    @stack('styles')
</head>

<body id="kt_body" class="@yield('body-class')">
<script>let defaultThemeMode = "light"; let themeMode; if ( document.documentElement ) { if ( document.documentElement.hasAttribute("data-bs-theme-mode")) { themeMode = document.documentElement.getAttribute("data-bs-theme-mode"); } else { if ( localStorage.getItem("data-bs-theme") !== null ) { themeMode = localStorage.getItem("data-bs-theme"); } else { themeMode = defaultThemeMode; } } if (themeMode === "system") { themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"; } document.documentElement.setAttribute("data-bs-theme", themeMode); }</script>

<style>
    .modern-navbar {
        background: #1e293b;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        position: sticky;
        top: 0;
        z-index: 1000;
    }
    .modern-navbar .menu-link {
        color: #cbd5e1;
        font-weight: 500;
        padding: 0.625rem 1rem;
        border-radius: 0.375rem;
        transition: all 0.2s ease;
        font-size: 0.875rem;
    }
    .modern-navbar .menu-link:hover {
        background: #334155;
        color: #fff;
    }
    .modern-navbar .menu-link.active {
        background: #3b82f6;
        color: #fff;
        font-weight: 600;
    }
    .modern-navbar .navbar-brand {
        color: #fff;
        font-weight: 700;
        font-size: 1.25rem;
        letter-spacing: -0.025em;
    }
</style>

<div class="modern-navbar app-header py-3">
    <div class="app-container container-xxl d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <a href="{{ url('/') }}" class="navbar-brand text-decoration-none">
                Pencatatan Uang Pribadi
            </a>
        </div>
        
        <div class="d-flex align-items-center gap-2">
            <div class="menu menu-rounded menu-lg-row d-flex align-items-center gap-1">
                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('category.*') ? 'active' : '' }}" href="{{ route('category.index') }}">
                        <span class="menu-title">Kategori</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('transaction.*') ? 'active' : '' }}" href="{{ route('transaction.index') }}">
                        <span class="menu-title">Pencatatan Uang</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@yield('body')

@stack('modals')

<div id="error_log_display"></div>

<script>const hostUrl = "{{ asset('assets') }}/";</script>
<script>const baseUrl = "{{ url('/') }}";</script>
<script src="{{ asset('assets_admin/plugins/global/plugins.bundle.js') }}"></script>
@stack('js_plugins')
<script src="{{ asset('assets_admin/js/scripts.bundle.js') }}"></script>
<script src="{{ asset('assets_admin/plugins/custom/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('assets_admin/js/auto-numeric.js') }}"></script>
<script src="{{ asset('assets_admin/js/io.js') }}"></script>
    <script>
        // Guarded SweetAlert usage to avoid ReferenceError if library not loaded yet
        @if(session()->has('success'))
            if (typeof Swal !== 'undefined' && typeof Swal.fire === 'function') {
                Swal.fire({
                    icon: 'success',
                    title: "{{ session('success') }}",
                });
            } else if (typeof swal !== 'undefined' && typeof swal.fire === 'function') {
                // fallback if lowercase swal is present
                swal.fire("{{ session('success') }}");
            } else {
                console.warn('SweetAlert not available to show success message');
            }
        @endif
        @if(session()->has('error'))
            if (typeof Swal !== 'undefined' && typeof Swal.fire === 'function') {
                Swal.fire({
                    icon: 'error',
                    title: "{{ session('error') }}",
                });
            } else if (typeof swal !== 'undefined' && typeof swal.fire === 'function') {
                swal.fire({
                    icon: 'error',
                    title: "{{ session('error') }}",
                });
            } else {
                console.warn('SweetAlert not available to show error message');
            }
        @endif
    </script>
@stack('scripts')
</body>
</html>
