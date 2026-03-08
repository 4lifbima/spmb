<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SPMB') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <script src="https://code.iconify.design/iconify-icon/2.3.0/iconify-icon.min.js"></script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="auth-body">
        <div class="auth-shell">
            <div class="auth-panel auth-panel--brand">
                <div class="auth-brand-mark">
                    <iconify-icon icon="solar:graduation-hat-bold-duotone"></iconify-icon>
                </div>
                <p class="auth-kicker">Sistem Penerimaan Murid Baru</p>
                <h1>Panel admin pendidikan yang rapi, cepat, dan siap dipakai panitia.</h1>
                <p class="auth-copy">
                    Kelola pendaftar, verifikasi berkas, jadwal ujian, kelulusan, serta laporan operasional
                    dalam satu dashboard solid tanpa gradien.
                </p>

                <div class="auth-highlights">
                    <div class="info-card">
                        <span>1.245</span>
                        <small>Pendaftar aktif</small>
                    </div>
                    <div class="info-card">
                        <span>71%</span>
                        <small>Berkas tervalidasi</small>
                    </div>
                    <div class="info-card">
                        <span>320</span>
                        <small>Siswa diterima</small>
                    </div>
                </div>
            </div>

            <div class="auth-panel auth-panel--form">
                <div class="auth-card">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
