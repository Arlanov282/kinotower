@extends('admin.layouts.app')

@section('title', 'Жанры фильма')
@section('page-title', 'Жанры фильма «'.$film->name.'»')

@section('content')
    <div class="card" style="max-width: 900px">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <a href="{{ route('admin.films.index') }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                <x-icon name="back" size="14" /> К фильмам
            </a>
            <a href="{{ route('admin.films.categories.create', $film) }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1">
                <x-icon name="plus" size="14" /> Добавить жанр
            </a>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped m-0">
                <thead><tr><th>ID</th><th>Жанр</th><th>Родительский жанр</th><th>Действия</th></tr></thead>
                <tbody>
                @forelse ($film->categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td><span class="badge-genre">{{ $category->name }}</span></td>
                        <td>{{ $category->parent?->name ?? '—' }}</td>
                        <td>
                            <div class="actions">
                                @include('admin.partials.delete', [
                                    'action' => route('admin.films.categories.destroy', [$film, $category]),
                                    'text' => 'Убрать жанр «'.$category->name.'» у фильма?',
                                ])
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">У фильма пока нет жанров</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
