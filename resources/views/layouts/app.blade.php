<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'Laravel Admin') }}</title>
    <script>
        if (localStorage.getItem('sidebar:collapsed') === 'true') {
            document.documentElement.classList.add('sidebar-collapsed');
        }

        const sidebarColor = localStorage.getItem('sidebar:color');

        if (sidebarColor) {
            document.documentElement.style.setProperty('--app-sidebar', sidebarColor);
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <div class="app-layout">
        <aside class="app-sidebar app-sidebar-fixed d-none d-lg-flex flex-column p-3">
            @include('partials.sidebar')
        </aside>

        <div class="offcanvas offcanvas-start app-sidebar text-bg-dark" tabindex="-1" id="mobileSidebar">
            <div class="offcanvas-body p-4">
                @include('partials.sidebar')
            </div>
        </div>

        <main class="app-main">
            @include('partials.navbar')

            <div class="container-fluid px-3 px-lg-4 py-4">
                @include('partials.breadcrumb')
                @yield('content')
            </div>

            @include('partials.footer')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
