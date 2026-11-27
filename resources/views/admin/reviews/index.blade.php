@extends('admin.layouts.app')

@section('title', 'Отзывы')
@section('page-title', $film ? 'Отзывы к фильму «'.$film->name.'»' : 'Отзывы')

@section('content')
    <div class="card">
        <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            @include('admin.partials.film-filter', ['route' => 'admin.reviews.index'])
            <span class="text-muted">Всего: {{ $reviews->total() }}</span>
        </div>
        <div class="card-body p-0">
            <table class="table m-0">
                <thead><tr><th>ID</th><th>Фильм</th><th>Пользователь</th><th>Отзыв</th><th>Дата</th><th>Статус</th><th>Действия</th></tr></thead>
                <tbody>
                @forelse ($reviews as $review)
                    <tr class="{{ $review->is_approved ? '' : 'table-warning' }}">
                        <td>{{ $review->id }}</td>
                        <td>{{ $review->film?->name }}</td>
                        <td>{{ $review->user?->fio }}</td>
                        <td style="max-width: 380px">{{ $review->message }}</td>
                        <td class="text-nowrap">{{ $review->created_at?->format('d.m.Y H:i') }}</td>
                        <td>
                            @if ($review->is_approved)
                                <span class="badge bg-success">Одобрен</span>
                            @else
                                <span class="badge bg-warning text-dark">На модерации</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <form action="{{ route('admin.reviews.approved', $review) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    @if ($review->is_approved)
                                        <button class="btn btn-secondary btn-act" title="Снять одобрение"><x-icon name="x" size="15" /></button>
                                    @else
                                        <button class="btn btn-success btn-act" title="Одобрить"><x-icon name="check" size="15" /></button>
                                    @endif
                                </form>
                                @include('admin.partials.delete', ['action' => route('admin.reviews.destroy', $review), 'text' => 'Удалить отзыв?'])
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Отзывов нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($reviews->hasPages())
            <div class="card-footer">{{ $reviews->links() }}</div>
        @endif
    </div>
@endsection
