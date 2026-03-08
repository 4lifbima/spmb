<aside
    class="sidebar"
    :class="{
        'is-open': sidebarOpen,
        'is-collapsed': collapsed
    }"
>
    <div class="sidebar__brand">
        <div class="sidebar__brand-mark">
            <iconify-icon icon="solar:graduation-hat-bold-duotone"></iconify-icon>
        </div>
        <div x-show="!collapsed" x-transition.opacity class="sidebar__brand-copy">
            <strong>{{ $shared['appName'] }}</strong>
            <span>{{ $shared['institution'] }}</span>
        </div>
    </div>

    <div class="sidebar__section">
        @foreach ($shared['navigation'] as $item)
            <a href="{{ route($item['route']) }}" class="sidebar__link {{ request()->routeIs($item['route']) ? 'is-active' : '' }}">
                <iconify-icon icon="{{ $item['icon'] }}"></iconify-icon>
                <span x-show="!collapsed" x-transition.opacity>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>

    <div class="sidebar__summary" x-show="!collapsed" x-transition.opacity>
        <p class="sidebar__caption">Ringkasan hari ini</p>
        <div class="sidebar__summary-card">
            <span>48</span>
            <small>Pendaftar masuk hari ini</small>
        </div>
    </div>

    <div class="sidebar__footer" x-show="!collapsed" x-transition.opacity>
        <div class="avatar-chip">{{ $shared['user']['initials'] }}</div>
        <div>
            <strong>{{ $shared['user']['name'] }}</strong>
            <span>{{ $shared['user']['role'] }}</span>
        </div>
    </div>

    <div class="sidebar__logout" x-show="!collapsed" x-transition.opacity>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar__link sidebar__link--logout">
                <iconify-icon icon="solar:logout-2-bold-duotone"></iconify-icon>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
