@extends('admin.layouts.app')

@php $isEdit = $country->exists; @endphp

@section('title', $isEdit ? 'Изменение страны' : 'Новая страна')
@section('page-title', $isEdit ? 'Изменение страны' : 'Новая страна')

@section('content')
    <div class="card" style="max-width: 600px">
        <form method="POST" action="{{ $isEdit ? route('admin.countries.update', $country) : route('admin.countries.store') }}">
            @csrf
            @if ($isEdit) @method('PUT') @endif
            <div class="card-body">
                <label for="name" class="form-label">Название *</label>
                <input id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $country->name) }}" maxlength="50" required autofocus>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="card-footer d-flex gap-2">
                <button class="btn btn-primary btn-sm">Сохранить</button>
                <a href="{{ route('admin.countries.index') }}" class="btn btn-outline-secondary btn-sm">Отмена</a>
            </div>
        </form>
    </div>
@endsection
