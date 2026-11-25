@extends('admin.layouts.app')

@section('title', 'Жанры')
@section('page-title', 'Жанры')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <span>Всего: {{ $categories->count() }}</span>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1">
                <x-icon name="plus" size="14" /> Добавить жанр
            </a>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped m-0">
                <thead><tr><th>ID</th><th>Название</th><th>Родительский жанр</th><th>Фильмов</th><th>Действия</th></tr></thead>
                <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td><span class="badge-genre">{{ $category->name }}</span></td>
                        <td>{{ $category->parent?->name ?? '—' }}</td>
                        <td>{{ $category->films_count }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning btn-act" title="Изменить">
                                    <x-icon name="edit" size="15" />
                                </a>
                                @include('admin.partials.delete', ['action' => route('admin.categories.destroy', $category), 'text' => 'Удалить жанр «'.$category->name.'»?'])
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Жанров нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
