<header class="admin-topbar">
    <button type="button" class="toggle" id="sidebarToggle" title="Свернуть меню">
        <x-icon name="menu" size="20" />
    </button>

    <div class="d-flex align-items-center gap-3">
        <span class="admin-name">{{ auth('admin')->user()->name }}</span>
        <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                <x-icon name="logout" size="14" /> Выйти
            </button>
        </form>
    </div>
</header>
