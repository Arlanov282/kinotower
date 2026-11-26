@extends('admin.layouts.app')

@section('title', 'Добавление жанра')
@section('page-title', 'Добавить жанр к фильму «'.$film->name.'»')

@section('content')
    <div class="card" style="max-width: 600px">
        <form method="POST" action="{{ route('admin.films.categories.store', $film) }}">
            @csrf
            <div class="card-body">
                @if ($categories->isEmpty())
                    <p class="text-muted m-0">Фильму уже добавлены все жанры.</p>
                @else
                    <label for="category_id" class="form-label">Жанр *</label>
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">— выберите жанр —</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @endif
            </div>
            <div class="card-footer d-flex gap-2">
                @if ($categories->isNotEmpty())
                    <button class="btn btn-primary btn-sm">Добавить</button>
                @endif
                <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-outline-secondary btn-sm">Отмена</a>
            </div>
        </form>
    </div>
@endsection
