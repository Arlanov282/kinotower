@extends('admin.layouts.app')

@section('title', 'Оценки')
@section('page-title', $film ? 'Оценки фильма «'.$film->name.'»' : 'Оценки')

@section('content')
    <div class="card">
        <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            @include('admin.partials.film-filter', ['route' => 'admin.ratings.index'])
            <span class="text-muted">
                Всего оценок: {{ $ratings->total() }}
                @if ($film)
                    &nbsp;·&nbsp; Средний балл: <strong>{{ $average ? number_format($average, 1) : '—' }}</strong>
                @endif
            </span>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped m-0">
                <thead><tr><th>ID</th><th>Фильм</th><th>Пользователь</th><th>Оценка</th><th>Дата</th><th>Действия</th></tr></thead>
                <tbody>
                @forelse ($ratings as $rating)
                    <tr>
                        <td>{{ $rating->id }}</td>
                        <td>{{ $rating->film?->name }}</td>
                        <td>{{ $rating->user?->fio }}</td>
                        <td><span class="badge bg-success">{{ $rating->ball }}</span></td>
                        <td>{{ $rating->created_at?->format('d.m.Y H:i') }}</td>
                        <td>
                            <div class="actions">
                                @include('admin.partials.delete', ['action' => route('admin.ratings.destroy', $rating), 'text' => 'Удалить оценку?'])
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Оценок нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($ratings->hasPages())
            <div class="card-footer">{{ $ratings->links() }}</div>
        @endif
    </div>
@endsection
