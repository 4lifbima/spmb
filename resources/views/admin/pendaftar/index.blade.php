@extends('layouts.app')

@section('content')
    <section class="metric-grid">
        @foreach ($summary as $item)
            <article class="metric-card">
                <div>
                    <p>{{ $item['label'] }}</p>
                    <strong>{{ $item['value'] }}</strong>
                </div>
                <span class="metric-card__pill">{{ $shared['activeWave'] }}</span>
            </article>
        @endforeach
    </section>

    <section class="table-card">
        <div class="section-head">
            <div>
                <h2>Daftar Pendaftar</h2>
                <p>Tabel pendaftar lengkap dengan filter jalur, gelombang, sekolah asal, dan status.</p>
            </div>
            <div class="button-row">
                <button class="button-secondary" type="button">Export Excel</button>
                <a href="{{ route('admin.pendaftar.create') }}" class="button">Tambah Pendaftar Manual</a>
            </div>
        </div>

        <form method="GET" class="filter-grid" style="margin: 20px 0;">
            <input class="input-field" type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau nomor pendaftaran">
            <select class="select-field" name="admission_path_id">
                <option value="">Semua Jalur</option>
                @foreach ($filters['paths'] as $option)
                    <option value="{{ $option->id }}" @selected((string) request('admission_path_id') === (string) $option->id)>{{ $option->name }}</option>
                @endforeach
            </select>
            <select class="select-field" name="school_id">
                <option value="">Semua Sekolah</option>
                @foreach ($filters['schools'] as $option)
                    <option value="{{ $option->id }}" @selected((string) request('school_id') === (string) $option->id)>{{ $option->name }}</option>
                @endforeach
            </select>
            <select class="select-field" name="wave_id">
                <option value="">Semua Gelombang</option>
                @foreach ($filters['waves'] as $option)
                    <option value="{{ $option->id }}" @selected((string) request('wave_id') === (string) $option->id)>{{ $option->name }}</option>
                @endforeach
            </select>
            <button class="button-secondary" type="submit">Terapkan Filter</button>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No. Pendaftaran</th>
                        <th>Nama Lengkap</th>
                        <th>Jalur</th>
                        <th>Asal Sekolah</th>
                        <th>Status Verifikasi</th>
                        <th>Status Kelulusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applicants as $applicant)
                        <tr>
                            <td>{{ $applicant['registration_no'] }}</td>
                            <td><div class="table-user"><span class="avatar-chip">{{ str($applicant->full_name)->explode(' ')->take(2)->map(fn ($part) => str($part)->substr(0, 1))->implode('') }}</span><strong>{{ $applicant->full_name }}</strong></div></td>
                            <td>{{ $applicant->admissionPath?->name }}</td>
                            <td>{{ $applicant->school?->name ?? '-' }}</td>
                            <td><x-badge-status :value="$applicant->status_administration === 'passed' ? 'Lolos Verifikasi' : ($applicant->status_administration === 'failed' ? 'Tidak Lolos' : 'Menunggu')" /></td>
                            <td><x-badge-status :value="$applicant->status_graduation === 'accepted' ? 'Diterima' : ($applicant->status_graduation === 'reserve' ? 'Cadangan' : ($applicant->status_graduation === 'rejected' ? 'Tidak Lulus' : 'Menunggu'))" /></td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.pendaftar.show', $applicant) }}" class="icon-button"><iconify-icon icon="solar:eye-bold-duotone"></iconify-icon></a>
                                    <a href="{{ route('admin.pendaftar.edit', $applicant) }}" class="icon-button"><iconify-icon icon="solar:pen-bold-duotone"></iconify-icon></a>
                                    <form method="POST" action="{{ route('admin.pendaftar.destroy', $applicant) }}" onsubmit="return confirm('Hapus pendaftar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="icon-button" type="submit"><iconify-icon icon="solar:trash-bin-trash-bold-duotone"></iconify-icon></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="table-muted">Belum ada data pendaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 18px;">{{ $applicants->links() }}</div>
    </section>
@endsection
