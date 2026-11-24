{{-- Красная кнопка удаления с подтверждением. Параметры: $action (URL), $text (вопрос) --}}
<form action="{{ $action }}" method="POST" class="d-inline"
      onsubmit="return confirm('{{ $text ?? 'Удалить запись?' }}')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-act" title="Удалить">
        <x-icon name="trash" size="14" />
    </button>
</form>
