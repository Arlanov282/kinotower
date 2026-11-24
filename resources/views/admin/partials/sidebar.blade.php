@php
    $menu = [
        ['route' => 'admin.dashboard',        'active' => 'admin.dashboard',    'icon' => 'home',     'title' => 'Главная'],
        ['route' => 'admin.countries.index',  'active' => 'admin.countries.*',  'icon' => 'globe',    'title' => 'Страны'],
        ['route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'icon' => 'tag',      'title' => 'Жанры'],
        ['route' => 'admin.films.index',      'active' => 'admin.films.*',      'icon' => 'film',     'title' => 'Фильмы'],
        ['route' => 'admin.users.index',      'active' => 'admin.users.*',      'icon' => 'users',    'title' => 'Пользователи'],
        ['route' => 'admin.reviews.index',    'active' => 'admin.reviews.*',    'icon' => 'comments', 'title' => 'Отзывы'],
        ['route' => 'admin.ratings.index',    'active' => 'admin.ratings.*',    'icon' => 'star',     'title' => 'Оценки'],
    ];
@endphp
<aside class="admin-sidebar">
    <a href="{{ route('admin.dashboard') }}" class="brand">
        <x-icon name="film" size="22" /> <span class="label">Kinotower</span>
    </a>
    <nav class="nav flex-column">
        @foreach ($menu as $item)
            @continue(! Route::has($item['route'])) {{-- раздел ещё не сделан --}}
            <a href="{{ route($item['route']) }}" title="{{ $item['title'] }}"
               class="nav-link {{ request()->routeIs($item['active']) ? 'active' : '' }}">
                <x-icon :name="$item['icon']" /> <span class="label">{{ $item['title'] }}</span>
            </a>
        @endforeach
    </nav>
</aside>
