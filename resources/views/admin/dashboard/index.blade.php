@extends('layouts.app')

@section('content')
    <section class="stats-grid">
        @foreach ($dashboard['stats'] as $stat)
            <x-stat-card :label="$stat['label']" :value="$stat['value']" :meta="$stat['meta']" :icon="$stat['icon']" :tone="$stat['tone']" />
        @endforeach
    </section>

    <section class="dashboard-grid">
        <article class="surface-card chart-card">
            <div class="card-head">
                <div>
                    <h2>Tren Pendaftaran</h2>
                    <p>Pergerakan pendaftar harian selama 7 hari terakhir.</p>
                </div>
                <button class="button-secondary">Lihat detail</button>
            </div>
            <canvas data-chart-type="line" data-label="Pendaftar" data-labels='@json($dashboard['registrationTrend']['labels'])' data-values='@json($dashboard['registrationTrend']['values'])'></canvas>
        </article>

        <article class="surface-card chart-card">
            <div class="card-head">
                <div>
                    <h2>Distribusi Jalur</h2>
                    <p>Reguler, prestasi, dan afirmasi.</p>
                </div>
            </div>
            <canvas data-chart-type="bar" data-label="Jalur" data-labels='@json($dashboard['pathDistribution']['labels'])' data-values='@json($dashboard['pathDistribution']['values'])'></canvas>
        </article>
    </section>

    <section class="content-grid">
        <div class="stack-grid">
            <article class="table-card">
                <div class="card-head">
                    <div>
                        <h2>Pendaftar Terbaru</h2>
                        <p>5 entri terbaru yang masuk ke sistem.</p>
                    </div>
                    <a href="{{ route('admin.pendaftar.index') }}" class="button-secondary">Kelola pendaftar</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Jalur</th>
                                <th>Status Verifikasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dashboard['latestApplicants'] as $applicant)
                                <tr>
                                    <td>
                                        <div class="table-user">
                                            <span class="avatar-chip">{{ $applicant['initials'] }}</span>
                                            <div>
                                                <strong>{{ $applicant['name'] }}</strong>
                                                <div class="table-muted">{{ $applicant['registration_no'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $applicant['path'] }}</td>
                                    <td><x-badge-status :value="$applicant['verification']" /></td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="{{ route('admin.pendaftar.show', 'demo') }}" class="icon-button"><iconify-icon icon="solar:eye-bold-duotone"></iconify-icon></a>
                                            <a href="{{ route('admin.pendaftar.edit', 'demo') }}" class="icon-button"><iconify-icon icon="solar:pen-bold-duotone"></iconify-icon></a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </article>

            <article class="surface-card chart-card">
                <div class="card-head">
                    <div>
                        <h2>Asal Sekolah</h2>
                        <p>Perbandingan sumber pendaftar berdasarkan sekolah.</p>
                    </div>
                </div>
                <canvas data-chart-type="pie" data-label="Sekolah" data-labels='@json($dashboard['schoolDistribution']['labels'])' data-values='@json($dashboard['schoolDistribution']['values'])'></canvas>
            </article>
        </div>

        <div class="stack-grid">
            <article class="surface-card">
                <div class="card-head">
                    <div>
                        <h2>Aktivitas Terkini</h2>
                        <p>Perubahan operasional terbaru dari panitia.</p>
                    </div>
                </div>
                <div class="timeline">
                    @foreach ($dashboard['activities'] as $activity)
                        <div class="timeline__item">
                            <h3>{{ $activity['title'] }}</h3>
                            <p>{{ $activity['time'] }}</p>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="surface-card chart-card">
                <div class="card-head">
                    <div>
                        <h2>Status Kelulusan</h2>
                        <p>Komposisi hasil seleksi saat ini.</p>
                    </div>
                </div>
                <canvas data-chart-type="doughnut" data-label="Kelulusan" data-labels='@json($dashboard['graduationStatus']['labels'])' data-values='@json($dashboard['graduationStatus']['values'])'></canvas>
            </article>

            <article class="surface-card">
                <div class="card-head">
                    <div>
                        <h2>Kalender Akademik</h2>
                        <p>Tanggal penting selama proses seleksi.</p>
                    </div>
                </div>
                <div class="calendar-list">
                    @foreach ($dashboard['calendarEvents'] as $event)
                        <div class="calendar-event">
                            <div class="calendar-event__date">{{ $event['date'] }}</div>
                            <div>
                                <strong>{{ $event['label'] }}</strong>
                                <div class="table-muted">Maret 2026</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>
        </div>
    </section>

    <nav class="bottom-nav">
        <a href="{{ route('admin.dashboard') }}"><iconify-icon icon="solar:home-2-bold-duotone"></iconify-icon><span>Dashboard</span></a>
        <a href="{{ route('admin.pendaftar.index') }}"><iconify-icon icon="solar:users-group-rounded-bold-duotone"></iconify-icon><span>Pendaftar</span></a>
        <a href="{{ route('admin.verifikasi.index') }}"><iconify-icon icon="solar:file-check-bold-duotone"></iconify-icon><span>Verifikasi</span></a>
        <a href="{{ route('admin.jadwal-ujian.index') }}"><iconify-icon icon="solar:calendar-mark-bold-duotone"></iconify-icon><span>Jadwal</span></a>
        <a href="{{ route('admin.laporan.index') }}"><iconify-icon icon="solar:chart-2-bold-duotone"></iconify-icon><span>Laporan</span></a>
    </nav>
@endsection
