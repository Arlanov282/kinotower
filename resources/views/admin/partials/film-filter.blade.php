{{-- Фильтр «по фильму». Параметры: $route, $films, $film --}}
<form method="GET" action="{{ route($route) }}" class="d-flex gap-2 flex-wrap">
    <select name="film_id" class="form-select form-select-sm" style="width: 220px">
        <option value="">Все фильмы</option>
        @foreach ($films as $item)
            <option value="{{ $item->id }}" @selected($film?->id === $item->id)>{{ $item->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-sm btn-dark-gray d-flex align-items-center gap-1">
        <x-icon name="filter" size="13" /> Применить
    </button>
    <a href="{{ route($route) }}" class="btn btn-sm btn-outline-secondary">Сбросить</a>
</form>
