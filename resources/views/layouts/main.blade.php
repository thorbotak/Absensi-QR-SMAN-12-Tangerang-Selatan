<!DOCTYPE html>
<html lang="id">
    <head>
        @include('layouts.head')
    </head>
    <body>
        @include('partials.navbar')
        @include('partials.sidebar')
        <div class="sidebar-backdrop" data-sidebar-close></div>

        <main class="app-main">
            @yield('container')
        </main>

        <script src="{{ asset('admintemplate/js/bootstrap.bundle.min.js') }}"></script>
        <script>
            (function () {
                var body = document.body;
                document.querySelectorAll('[data-sidebar-toggle]').forEach(function (btn) {
                    btn.addEventListener('click', function () { body.classList.toggle('sidebar-open'); });
                });
                document.querySelectorAll('[data-sidebar-close]').forEach(function (el) {
                    el.addEventListener('click', function () { body.classList.remove('sidebar-open'); });
                });
            })();
        </script>
        @stack('scripts')
    </body>
</html>
