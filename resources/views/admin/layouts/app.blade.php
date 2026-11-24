<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Админ-панель') | Kinotower</title>
    {{-- Все стили лежат в public/assets — интернет не нужен --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    <script>
        // Восстанавливаем состояние меню (свёрнуто/развёрнуто) до отрисовки страницы
        try { if (localStorage.getItem('sidebar') === 'collapsed') document.documentElement.classList.add('pre-collapsed'); } catch (e) {}
    </script>
    @stack('styles')
</head>
<body>
<script>if (document.documentElement.classList.contains('pre-collapsed')) document.body.classList.add('sidebar-collapsed');</script>
<div class="admin-wrapper">

    @include('admin.partials.sidebar')

    <div class="admin-main">
        @include('admin.partials.navbar')

        <main class="admin-content">
            <h1 class="page-title">@yield('page-title', 'Главная')</h1>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="admin-footer">
            <strong>Kinotower</strong> &copy; {{ date('Y') }}
        </footer>
    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script>
    // Кнопка ☰ — свернуть/развернуть боковое меню
    document.getElementById('sidebarToggle').addEventListener('click', function () {
        document.body.classList.toggle('sidebar-collapsed');
        try {
            localStorage.setItem('sidebar', document.body.classList.contains('sidebar-collapsed') ? 'collapsed' : 'open');
        } catch (e) {}
    });
</script>
@stack('scripts')
</body>
</html>
