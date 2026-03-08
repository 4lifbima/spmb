<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ ($pageTitle ?? 'SPMB Dashboard') . ' | ' . config('app.name', 'SPMB') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <script src="https://code.iconify.design/iconify-icon/2.3.0/iconify-icon.min.js"></script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="app-body">
        @php($shared = $shared ?? \App\Support\SpmbDemo::shared())
        <div class="app-shell" x-data="{ sidebarOpen: false, collapsed: false }">
            <div
                class="app-overlay"
                :class="{ 'is-active': sidebarOpen }"
                @click="sidebarOpen = false"
            ></div>

            @include('components.sidebar', ['shared' => $shared])

            <div class="app-main">
                @include('components.header', [
                    'shared' => $shared,
                    'pageTitle' => $pageTitle ?? 'Dashboard',
                    'pageDescription' => $pageDescription ?? null,
                    'breadcrumbs' => $breadcrumbs ?? [],
                ])

                <main class="app-content">
                    @if (session('status'))
                        <div class="alert-success">{{ session('status') }}</div>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
