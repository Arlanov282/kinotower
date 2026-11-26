@extends('admin.layouts.app')

@php $isEdit = $film->exists; @endphp

@section('title', $isEdit ? 'Редактирование фильма' : 'Новый фильм')
@section('page-title', $isEdit ? 'Редактирование: '.$film->name : 'Новый фильм')

@section('content')
    <div class="card" style="max-width: 1000px">
        <form method="POST" action="{{ $isEdit ? route('admin.films.update', $film) : route('admin.films.store') }}">
            @csrf
            @if ($isEdit) @method('PUT') @endif
            <div class="card-body row g-3">
                <div class="col-md-8">
                    <label class="form-label">Название *</label>
                    <input name="name" class="form-control" value="{{ old('name', $film->name) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Страна *</label>
                    <select name="country_id" class="form-select" required>
                        <option value="">— выберите —</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" @selected(old('country_id', $film->country_id) == $country->id)>{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Длительность, мин *</label>
                    <input type="number" name="duration" class="form-control" value="{{ old('duration', $film->duration) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Год выпуска *</label>
                    <input type="number" name="year_of_issue" class="form-control" value="{{ old('year_of_issue', $film->year_of_issue) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Возрастное ограничение *</label>
                    <input type="number" name="age" class="form-control" value="{{ old('age', $film->age) }}" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Ссылка на видео *</label>
                    <input name="link_video" class="form-control" value="{{ old('link_video', $film->link_video) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ссылка на постер</label>
                    <input name="link_img" class="form-control" value="{{ old('link_img', $film->link_img) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ссылка на Кинопоиск</label>
                    <input name="link_kinopoisk" class="form-control" value="{{ old('link_kinopoisk', $film->link_kinopoisk) }}">
                </div>
            </div>
            <div class="card-footer d-flex gap-2">
                <button class="btn btn-primary btn-sm">Сохранить</button>
                <a href="{{ route('admin.films.index') }}" class="btn btn-outline-secondary btn-sm">Отмена</a>
            </div>
        </form>
    </div>
@endsection
