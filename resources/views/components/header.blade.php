<header class="topbar">
    <div class="topbar__left">
        <button type="button" class="icon-button lg:hidden" @click="sidebarOpen = true">
            <iconify-icon icon="solar:hamburger-menu-bold-duotone"></iconify-icon>
        </button>

        <button type="button" class="icon-button hidden lg:inline-flex" @click="collapsed = !collapsed">
            <iconify-icon icon="solar:siderbar-bold-duotone"></iconify-icon>
        </button>

        <div>
            <div class="breadcrumbs">
                @foreach ($breadcrumbs as $breadcrumb)
                    <span>{{ $breadcrumb }}</span>
                @endforeach
            </div>
            <h1>{{ $pageTitle }}</h1>
            @if ($pageDescription)
                <p>{{ $pageDescription }}</p>
            @endif
        </div>
    </div>

    <div class="topbar__right">
        <label class="search-field">
            <iconify-icon icon="solar:magnifer-bold-duotone"></iconify-icon>
            <input type="text" placeholder="Cari pendaftar, NISN, atau nomor pendaftaran">
        </label>

        <select class="select-field">
            @foreach ($shared['waves'] as $wave)
                <option @selected($wave === $shared['activeWave'])>{{ $wave }}</option>
            @endforeach
        </select>

        <div class="year-pill">{{ $shared['academicYear'] }}</div>

        <button type="button" class="icon-button icon-button--badge" data-notification-count="{{ $shared['notifications'] }}">
            <iconify-icon icon="solar:bell-bold-duotone"></iconify-icon>
        </button>

        <button type="button" class="icon-button" data-theme-toggle>
            <iconify-icon icon="solar:moon-bold-duotone"></iconify-icon>
        </button>

        <div class="topbar__user">
            <span class="avatar-chip">{{ $shared['user']['initials'] }}</span>
            <div>
                <strong>{{ $shared['user']['name'] }}</strong>
                <p>{{ $shared['user']['role'] }}</p>
            </div>
        </div>
    </div>
</header>
