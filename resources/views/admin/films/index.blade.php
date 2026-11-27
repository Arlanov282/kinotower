@extends('admin.layouts.app')

@section('title', 'Фильмы')
@section('page-title', 'Фильмы')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
            {{-- Фильтр по стране и жанру --}}
            <form method="GET" action="{{ route('admin.films.index') }}" class="d-flex gap-2 flex-wrap">
                <select name="country_id" class="form-select form-select-sm" style="width: 145px">
                    <option value="">Все страны</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}" @selected(request('country_id') == $country->id)>{{ $country->name }}</option>
                    @endforeach
                </select>
                <select name="category_id" class="form-select form-select-sm" style="width: 130px">
                    <option value="">Все жанры</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-dark-gray d-flex align-items-center gap-1">
                    <x-icon name="filter" size="13" /> Применить
                </button>
                <a href="{{ route('admin.films.index') }}" class="btn btn-sm btn-outline-secondary">Сбросить</a>
            </form>

            <a href="{{ route('admin.films.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1">
                <x-icon name="plus" size="14" /> Добавить фильм
            </a>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped m-0">
                <thead>
                <tr>
                    <th>ID</th><th>Название</th><th>Страна</th><th>Жанры</th>
                    <th>Год</th><th>Длит.</th><th>Возраст</th><th>Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($films as $film)
                    <tr>
                        <td>{{ $film->id }}</td>
                        <td>{{ $film->name }}</td>
                        <td>{{ $film->country?->name }}</td>
                        <td>
                            @foreach ($film->categories as $category)
                                <span class="badge-genre">{{ $category->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $film->year_of_issue }}</td>
                        <td>{{ $film->duration }} мин</td>
                        <td>{{ $film->age }}+</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.films.show', $film) }}" class="btn btn-info btn-act" title="Просмотр">
                                    <x-icon name="eye" size="15" />
                                </a>
                                <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-secondary btn-act" title="Жанры фильма">
                                    <x-icon name="tag" size="15" />
                                </a>
                                <a href="{{ route('admin.reviews.index', ['film_id' => $film->id]) }}" class="btn btn-primary btn-act" title="Отзывы">
                                    <x-icon name="comments" size="15" />
                                </a>
                                <a href="{{ route('admin.ratings.index', ['film_id' => $film->id]) }}" class="btn btn-success btn-act" title="Оценки">
                                    <x-icon name="star" size="15" />
                                </a>
                                <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-warning btn-act" title="Редактировать">
                                    <x-icon name="edit" size="15" />
                                </a>
                                @include('admin.partials.delete', ['action' => route('admin.films.destroy', $film), 'text' => 'Удалить фильм «'.$film->name.'»?'])
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Фильмы не найдены</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($films->hasPages())
            <div class="card-footer">{{ $films->links() }}</div>
        @endif
    </div>
@endsection
