@extends('admin.layouts.app')

@php $isEdit = $category->exists; @endphp

@section('title', $isEdit ? 'Изменение жанра' : 'Новый жанр')
@section('page-title', $isEdit ? 'Изменение жанра' : 'Новый жанр')

@section('content')
    <div class="card" style="max-width: 600px">
        <form method="POST" action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if ($isEdit) @method('PUT') @endif
            <div class="card-body">
                <div class="mb-3">
                    <label for="name" class="form-label">Название *</label>
                    <input id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $category->name) }}" maxlength="150" required autofocus>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="parent_id" class="form-label">Родительский жанр</label>
                    <select id="parent_id" name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                        <option value="">— нет —</option>
                        @foreach ($parents as $parent)
                            <option value="{{ $parent->id }}" @selected(old('parent_id', $category->parent_id) == $parent->id)>{{ $parent->name }}</option>
                        @endforeach
                    </select>
                    @error('parent_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="card-footer d-flex gap-2">
                <button class="btn btn-primary btn-sm">Сохранить</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm">Отмена</a>
            </div>
        </form>
    </div>
@endsection
