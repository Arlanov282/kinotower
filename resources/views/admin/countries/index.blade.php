@extends('admin.layouts.app')

@section('title', 'Страны')
@section('page-title', 'Страны')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <span>Всего: {{ $countries->count() }}</span>
            <a href="{{ route('admin.countries.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1">
                <x-icon name="plus" size="14" /> Добавить страну
            </a>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped m-0">
                <thead><tr><th>ID</th><th>Название</th><th>Фильмов</th><th>Действия</th></tr></thead>
                <tbody>
                @forelse ($countries as $country)
                    <tr>
                        <td>{{ $country->id }}</td>
                        <td>{{ $country->name }}</td>
                        <td>{{ $country->films_count }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.countries.edit', $country) }}" class="btn btn-warning btn-act" title="Изменить">
                                    <x-icon name="edit" size="15" />
                                </a>
                                @include('admin.partials.delete', ['action' => route('admin.countries.destroy', $country), 'text' => 'Удалить страну «'.$country->name.'»?'])
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Стран нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
