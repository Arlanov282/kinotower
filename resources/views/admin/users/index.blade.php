@extends('admin.layouts.app')

@section('title', 'Пользователи')
@section('page-title', 'Пользователи')

@section('content')
    <div class="card">
        <div class="card-header py-3">
            {{-- Переключатель: активные / удалённые / все --}}
            <div class="btn-group btn-group-sm">
                <a href="{{ route('admin.users.index', ['status' => 'active']) }}"
                   class="btn {{ $status === 'active' ? 'btn-primary' : 'btn-outline-primary' }}">Активные</a>
                <a href="{{ route('admin.users.index', ['status' => 'deleted']) }}"
                   class="btn {{ $status === 'deleted' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Удалённые <span class="badge bg-danger ms-1">{{ $deletedCount }}</span>
                </a>
                <a href="{{ route('admin.users.index', ['status' => 'all']) }}"
                   class="btn {{ $status === 'all' ? 'btn-primary' : 'btn-outline-primary' }}">Все</a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped m-0">
                <thead>
                <tr><th>ID</th><th>ФИО</th><th>Email</th><th>Пол</th><th>Дата рождения</th>
                    <th>Отзывов</th><th>Оценок</th><th>Статус</th><th>Действия</th></tr>
                </thead>
                <tbody>
                @forelse ($users as $user)
                    <tr class="{{ $user->trashed() ? 'text-muted' : '' }}">
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->fio }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->gender?->name }}</td>
                        <td>{{ $user->birthday?->format('d.m.Y') ?? '—' }}</td>
                        <td>{{ $user->reviews_count }}</td>
                        <td>{{ $user->ratings_count }}</td>
                        <td>
                            @if ($user->trashed())
                                <span class="badge bg-danger">Удалён {{ $user->deleted_at->format('d.m.Y') }}</span>
                            @else
                                <span class="badge bg-success">Активен</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                @if ($user->trashed())
                                    <form action="{{ route('admin.users.restore', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-success btn-act" title="Восстановить"><x-icon name="restore" size="15" /></button>
                                    </form>
                                @else
                                    @include('admin.partials.delete', ['action' => route('admin.users.destroy', $user), 'text' => 'Удалить пользователя «'.$user->fio.'»?'])
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">Пользователей нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="card-footer">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
