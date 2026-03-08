@extends('layouts.app')

@section('content')
    <section class="content-grid">
        <article class="surface-card chart-card">
            <div class="section-head">
                <div>
                    <h2>Top Sekolah Asal</h2>
                    <p>Ranking sekolah dengan jumlah pendaftar terbanyak.</p>
                </div>
                <div class="button-row">
                    <button class="button-secondary" type="button">Import Excel</button>
                </div>
            </div>
            <canvas data-chart-type="bar" data-label="Sekolah" data-labels='@json($topSchools->pluck('name'))' data-values='@json($topSchools->pluck('applicants_count'))'></canvas>
        </article>

        <article class="surface-card">
            <div class="card-head">
                <div>
                    <h2>Ringkasan</h2>
                    <p>Pantauan sekolah pengirim aktif.</p>
                </div>
            </div>
            <div class="detail-list">
                <div class="detail-item"><strong>{{ $schools->total() }} sekolah</strong><div class="table-muted">tercatat dalam master data</div></div>
                <div class="detail-item"><strong>{{ $topSchools->first()?->applicants_count ?? 0 }} pendaftar</strong><div class="table-muted">asal tertinggi saat ini</div></div>
                <div class="detail-item"><strong>{{ $topSchools->count() }} sekolah teratas</strong><div class="table-muted">ditampilkan pada grafik</div></div>
            </div>
        </article>
    </section>

    <section class="surface-card">
        <div class="card-head">
            <div>
                <h2>Form Sekolah</h2>
                <p>Tambah master sekolah asal baru ke sistem.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.sekolah.store') }}" class="form-grid">
            @csrf
            <div class="detail-list">
                <div><label>NPSN</label><input class="input-field" type="text" name="npsn"></div>
                <div><label>Nama sekolah</label><input class="input-field" type="text" name="name" required></div>
                <div><label>Jenjang</label><input class="input-field" type="text" name="level"></div>
                <div><label>Kota/Kabupaten</label><input class="input-field" type="text" name="city"></div>
            </div>
            <div class="detail-list">
                <div><label>Provinsi</label><input class="input-field" type="text" name="province"></div>
                <div><label>Telepon</label><input class="input-field" type="text" name="phone"></div>
                <div><label>Alamat</label><textarea class="textarea-field" name="address"></textarea></div>
                <div class="button-row"><span></span><button class="button" type="submit">Simpan Sekolah</button></div>
            </div>
        </form>
    </section>

    <section class="table-card">
        <div class="card-head">
            <div>
                <h2>Master Sekolah</h2>
                <p>Data NPSN, alamat, dan akumulasi pendaftar per sekolah.</p>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NPSN</th>
                        <th>Nama Sekolah</th>
                        <th>Alamat</th>
                        <th>Kota/Kab</th>
                        <th>Jumlah Pendaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schools as $school)
                        <tr>
                            <td>{{ $school->npsn }}</td>
                            <td>{{ $school->name }}</td>
                            <td>{{ $school->address }}</td>
                            <td>{{ $school->city }}</td>
                            <td>{{ $school->applicants_count }}</td>
                            <td>
                                <details>
                                    <summary class="button-ghost">Edit</summary>
                                    <form method="POST" action="{{ route('admin.sekolah.update', $school) }}" class="detail-list" style="margin-top: 12px;">
                                        @csrf
                                        @method('PUT')
                                        <input class="input-field" type="text" name="npsn" value="{{ $school->npsn }}">
                                        <input class="input-field" type="text" name="name" value="{{ $school->name }}">
                                        <input class="input-field" type="text" name="city" value="{{ $school->city }}">
                                        <textarea class="textarea-field" name="address">{{ $school->address }}</textarea>
                                        <div class="button-row"><span></span><button class="button-secondary" type="submit">Update</button></div>
                                    </form>
                                    <form method="POST" action="{{ route('admin.sekolah.destroy', $school) }}" onsubmit="return confirm('Hapus sekolah ini?')" style="margin-top: 12px;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button-ghost" type="submit">Hapus</button>
                                    </form>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="table-muted">Belum ada data sekolah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 18px;">{{ $schools->links() }}</div>
    </section>
@endsection
