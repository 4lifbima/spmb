@extends('layouts.app')

@section('content')
    <section class="metric-grid">
        @foreach ($data['queueStats'] as $item)
            <article class="metric-card metric-card--{{ $item['tone'] }}">
                <div>
                    <p>{{ $item['label'] }}</p>
                    <strong>{{ $item['value'] }}</strong>
                </div>
                <span class="metric-card__pill">{{ $item['tone'] }}</span>
            </article>
        @endforeach
    </section>

    <section class="content-grid">
        <article class="surface-card">
            <div class="card-head">
                <div>
                    <h2>Antrian Verifikasi</h2>
                    <p>Filter cepat pendaftar yang perlu diverifikasi hari ini.</p>
                </div>
                <x-badge-status value="Progress 71%" />
            </div>

            <div class="detail-list">
                @foreach ($data['queue'] as $applicant)
                    <div class="document-card">
                        <div class="section-head">
                            <div>
                                <strong>{{ $applicant['name'] }}</strong>
                                <div class="table-muted">{{ $applicant['path'] }}</div>
                            </div>
                            <x-badge-status :value="$applicant['status']" />
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 20px;">
                <div class="section-head">
                    <strong>Progress verifikasi hari ini</strong>
                    <span class="table-muted">{{ $data['progress'] }}%</span>
                </div>
                <div class="progress-track">
                    <span style="width: {{ $data['progress'] }}%"></span>
                </div>
            </div>
        </article>

        <article class="surface-card">
            <div class="card-head">
                <div>
                    <h2>Panel Verifikasi</h2>
                    <p>Dokumen pendaftar aktif dan keputusan validasi.</p>
                </div>
                <div class="year-pill">Rata-rata {{ $data['averageTime'] }}</div>
            </div>

            <div class="document-grid">
                @foreach ($data['documents'] as $document)
                    <div class="document-card">
                        <strong>{{ $document['title'] }}</strong>
                        <p class="small-copy">Thumbnail / preview dokumen tersedia di implementasi backend.</p>
                        <div class="button-row">
                            <button class="button-secondary" type="button">Terima</button>
                            <button class="button-ghost" type="button">Tolak</button>
                            <button class="button-ghost" type="button">Lihat</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 20px;">
                <label>Catatan verifikasi</label>
                <textarea class="textarea-field" placeholder="Masukkan alasan penolakan atau catatan tambahan"></textarea>
            </div>

            <div class="button-row" style="margin-top: 20px;">
                <button class="button-secondary">Pendaftar berikutnya</button>
                <button class="button">Simpan Verifikasi</button>
            </div>
        </article>
    </section>
@endsection
