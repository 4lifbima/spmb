@extends('layouts.app')

@section('content')
    <section class="surface-card">
        <div class="section-head">
            <div class="table-user">
                <span class="avatar-chip">{{ str($applicant->full_name)->explode(' ')->take(2)->map(fn ($part) => str($part)->substr(0, 1))->implode('') }}</span>
                <div>
                    <h2>{{ $applicant->full_name }}</h2>
                    <p>{{ $applicant->registration_no }}</p>
                </div>
            </div>
            <div class="button-row">
                <x-badge-status :value="$applicant->status_graduation === 'accepted' ? 'Diterima' : ($applicant->status_graduation === 'reserve' ? 'Cadangan' : ($applicant->status_graduation === 'rejected' ? 'Tidak Lulus' : 'Menunggu'))" />
                <a href="{{ route('admin.pendaftar.edit', $applicant) }}" class="button">Edit Data</a>
            </div>
        </div>

        <div class="detail-tabs">
            <button class="detail-tab is-active">Data Pribadi</button>
            <button class="detail-tab">Data Pendidikan</button>
            <button class="detail-tab">Berkas Upload</button>
            <button class="detail-tab">Jadwal Ujian</button>
            <button class="detail-tab">Kelulusan & Daftar Ulang</button>
        </div>

        <div class="two-column">
            <article class="surface-card">
                <div class="card-head"><div><h2>Data Pribadi</h2></div></div>
                <div class="detail-list">
                    <div class="detail-item"><strong>NIK</strong><div class="table-muted">{{ $applicant->nik }}</div></div>
                    <div class="detail-item"><strong>NISN</strong><div class="table-muted">{{ $applicant->nisn }}</div></div>
                    <div class="detail-item"><strong>Tempat, Tanggal Lahir</strong><div class="table-muted">{{ $applicant->birth_place }}, {{ optional($applicant->birth_date)->translatedFormat('d F Y') }}</div></div>
                    <div class="detail-item"><strong>Jenis Kelamin</strong><div class="table-muted">{{ $applicant->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</div></div>
                    <div class="detail-item"><strong>Agama</strong><div class="table-muted">{{ $applicant->religion }}</div></div>
                    <div class="detail-item"><strong>Kontak</strong><div class="table-muted">{{ $applicant->phone }} / {{ $applicant->email }}</div></div>
                    <div class="detail-item"><strong>Alamat</strong><div class="table-muted">{{ $applicant->address }}</div></div>
                </div>
            </article>

            <article class="surface-card">
                <div class="card-head"><div><h2>Data Pendidikan</h2></div></div>
                <div class="detail-list">
                    <div class="detail-item"><strong>Asal Sekolah</strong><div class="table-muted">{{ $applicant->school?->name ?? '-' }}</div></div>
                    <div class="detail-item"><strong>Jalur</strong><div class="table-muted">{{ $applicant->admissionPath?->name ?? '-' }}</div></div>
                    <div class="detail-item"><strong>Gelombang</strong><div class="table-muted">{{ $applicant->wave?->name ?? '-' }}</div></div>
                    <div class="detail-item"><strong>Tahun Lulus</strong><div class="table-muted">{{ $applicant->graduation_year ?? '-' }}</div></div>
                    <div class="detail-item"><strong>Nilai Rata-rata</strong><div class="table-muted">{{ $applicant->average_score ?? '-' }}</div></div>
                    <div class="detail-item"><strong>Prestasi</strong><div class="table-muted">{{ $applicant->achievement_notes ?: '-' }}</div></div>
                </div>
            </article>
        </div>

        <section class="content-grid" style="margin-top: 20px;">
            <article class="surface-card">
                <div class="card-head"><div><h2>Berkas Upload</h2><p>Status verifikasi per dokumen.</p></div></div>
                <div class="document-grid">
                    <div class="document-card"><div class="section-head"><strong>Pas Foto</strong><x-badge-status :value="$applicant->status_administration === 'passed' ? 'Diterima' : 'Menunggu'" /></div><p class="small-copy">Modul upload dokumen siap diteruskan ke tahap berikutnya.</p></div>
                    <div class="document-card"><div class="section-head"><strong>Kartu Keluarga</strong><x-badge-status :value="$applicant->status_administration === 'failed' ? 'Tidak Lolos' : 'Menunggu'" /></div><p class="small-copy">Data verifikasi sementara mengikuti status administrasi.</p></div>
                </div>
            </article>

            <div class="stack-grid">
                <article class="surface-card">
                    <div class="card-head"><div><h2>Jadwal Ujian</h2></div></div>
                    <div class="detail-list">
                        <div class="detail-item"><strong>Status Kehadiran</strong><div class="table-muted">{{ ucfirst($applicant->status_exam) }}</div></div>
                        <div class="detail-item"><strong>Gelombang</strong><div class="table-muted">{{ $applicant->wave?->name ?? '-' }}</div></div>
                    </div>
                </article>

                <article class="surface-card">
                    <div class="card-head"><div><h2>Kelulusan & Daftar Ulang</h2></div></div>
                    <div class="detail-list">
                        <div class="detail-item"><strong>Status Kelulusan</strong><div class="table-muted">{{ ucfirst($applicant->status_graduation) }}</div></div>
                        <div class="detail-item"><strong>Status Daftar Ulang</strong><div class="table-muted">{{ ucfirst($applicant->status_reregistration) }}</div></div>
                        <div class="detail-item"><strong>Data Orang Tua</strong><div class="table-muted">{{ $applicant->parent?->father_name ?? '-' }} / {{ $applicant->parent?->mother_name ?? '-' }}</div></div>
                    </div>
                </article>
            </div>
        </section>
    </section>
@endsection
