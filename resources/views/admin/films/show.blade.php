@extends('admin.layouts.app')

@section('title', $film->name)
@section('page-title', $film->name)

@section('content')
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                @if ($film->link_img)
                    <div class="col-md-3 mb-3">
                        <img src="{{ $film->link_img }}" alt="{{ $film->name }}" class="img-fluid rounded">
                    </div>
                @endif
                <div class="col">
                    <table class="table table-sm table-borderless m-0" style="max-width: 600px">
                        <tr><th style="width: 200px">ID</th><td>{{ $film->id }}</td></tr>
                        <tr><th>Страна</th><td>{{ $film->country?->name }}</td></tr>
                        <tr><th>Жанры</th><td>
                            @forelse ($film->categories as $category)
                                <span class="badge-genre">{{ $category->name }}</span>
                            @empty — @endforelse
                        </td></tr>
                        <tr><th>Год выпуска</th><td>{{ $film->year_of_issue }}</td></tr>
                        <tr><th>Длительность</th><td>{{ $film->duration }} мин</td></tr>
                        <tr><th>Возраст</th><td>{{ $film->age }}+</td></tr>
                        <tr><th>Рейтинг</th><td>
                            {{ $film->ratings_avg_ball ? number_format($film->ratings_avg_ball, 1) : '—' }}
                            <span class="text-muted">({{ $film->ratings_count }} оценок)</span>
                        </td></tr>
                        <tr><th>Видео</th><td><a href="{{ $film->link_video }}" target="_blank">{{ $film->link_video }}</a></td></tr>
                        <tr><th>Кинопоиск</th><td>
                            @if ($film->link_kinopoisk)
                                <a href="{{ $film->link_kinopoisk }}" target="_blank">{{ $film->link_kinopoisk }}</a>
                            @else — @endif
                        </td></tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="card-footer d-flex gap-2">
            <a href="{{ route('admin.films.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                <x-icon name="back" size="14" /> К списку
            </a>
            <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-warning btn-sm d-flex align-items-center gap-1">
                <x-icon name="edit" size="14" /> Редактировать
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-bold">Отзывы ({{ $film->reviews->count() }})</div>
        <ul class="list-group list-group-flush">
            @forelse ($film->reviews as $review)
                <li class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $review->user?->fio }}</strong>
                        <span class="text-muted small">{{ $review->created_at?->format('d.m.Y H:i') }}</span>
                    </div>
                    <div>{{ $review->message }}</div>
                    @unless ($review->is_approved)
                        <span class="badge bg-warning text-dark">На модерации</span>
                    @endunless
                </li>
            @empty
                <li class="list-group-item text-muted">Отзывов пока нет</li>
            @endforelse
        </ul>
    </div>
@endsection
