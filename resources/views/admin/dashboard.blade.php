@extends('admin.layouts.app')

@section('title', 'Главная')
@section('page-title', 'Главная')

@section('content')
    @php
        $boxes = [
            ['Фильмы', $filmsCount, 'bg-c-info', 'film', 'admin.films.index'],
            ['Пользователи', $usersCount, 'bg-c-success', 'users', 'admin.users.index'],
            ['Жанры', $categoriesCount, 'bg-c-warning', 'tag', 'admin.categories.index'],
            ['Отзывы на модерации', $reviewsPending, 'bg-c-danger', 'comments', 'admin.reviews.index'],
        ];
    @endphp
    <div class="row g-3 mb-3">
        @foreach ($boxes as [$title, $value, $color, $icon, $route])
            <div class="col-lg-3 col-sm-6">
                <div class="small-box {{ $color }}">
                    <div class="inner">
                        <h3>{{ $value }}</h3>
                        <p class="m-0">{{ $title }}</p>
                    </div>
                    <x-icon :name="$icon" size="60" class="big-icon" />
                    @if (Route::has($route))
                        <a href="{{ route($route) }}" class="footer-link">Подробнее &rarr;</a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header fw-bold">Добро пожаловать, {{ auth('admin')->user()->name }}!</div>
        <div class="card-body">
            Это админ-панель онлайн-кинотеатра Kinotower. В базе {{ $countriesCount }} стран,
            {{ $categoriesCount }} жанров и {{ $filmsCount }} фильмов.
        </div>
    </div>
@endsection
