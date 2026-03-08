@extends('layouts.app')

@section('content')
    <section class="metric-grid">
        @foreach ($data['reportStats'] as $item)
            <article class="metric-card">
                <div>
                    <p>{{ $item['label'] }}</p>
                    <strong style="font-size: 1.45rem;">{{ $item['value'] }}</strong>
                </div>
                <span class="metric-card__pill">aktif</span>
            </article>
        @endforeach
    </section>

    <section class="surface-card">
        <div class="section-head">
            <div>
                <h2>Tab Laporan</h2>
                <p>Filter dan export laporan sesuai kebutuhan panitia.</p>
            </div>
            <div class="button-row">
                <button class="button-secondary">Export PDF</button>
                <button class="button">Export Excel</button>
            </div>
        </div>

        <div class="detail-tabs" style="margin-top: 20px;">
            @foreach ($data['tabs'] as $index => $tab)
                <button class="detail-tab {{ $index === 0 ? 'is-active' : '' }}">{{ $tab }}</button>
            @endforeach
        </div>

        <div class="content-grid">
            <article class="surface-card chart-card">
                <div class="card-head">
                    <div>
                        <h2>Tren Pendaftaran per Gelombang</h2>
                        <p>Ringkasan pendaftar berdasarkan gelombang aktif.</p>
                    </div>
                </div>
                <canvas data-chart-type="bar" data-label="Pendaftar" data-labels='@json($data['trend']['labels'])' data-values='@json($data['trend']['values'])'></canvas>
            </article>

            <article class="surface-card">
                <div class="card-head">
                    <div>
                        <h2>Rekap Cepat</h2>
                        <p>Keluaran laporan yang umum dibutuhkan.</p>
                    </div>
                </div>
                <div class="detail-list">
                    <div class="detail-item"><strong>Laporan Pendaftaran</strong><div class="table-muted">Rekap per jalur dan periode</div></div>
                    <div class="detail-item"><strong>Laporan Verifikasi</strong><div class="table-muted">Status dokumen per operator</div></div>
                    <div class="detail-item"><strong>Laporan Ujian</strong><div class="table-muted">Kehadiran dan distribusi nilai</div></div>
                    <div class="detail-item"><strong>Laporan Kelulusan</strong><div class="table-muted">Persentase lulus per jalur</div></div>
                    <div class="detail-item"><strong>Laporan Demografi</strong><div class="table-muted">Jenis kelamin, agama, pekerjaan orang tua</div></div>
                </div>
            </article>
        </div>
    </section>
@endsection
