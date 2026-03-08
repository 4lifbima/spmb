@extends('layouts.app')

@section('content')
    <section class="metric-grid">
        @foreach ($data['summary'] as $item)
            <article class="metric-card metric-card--{{ $item['tone'] }}">
                <div>
                    <p>{{ $item['label'] }}</p>
                    <strong>{{ $item['value'] }}</strong>
                </div>
                <span class="metric-card__pill">{{ $item['tone'] }}</span>
            </article>
        @endforeach
    </section>

    <section class="table-card">
        <div class="section-head">
            <div>
                <h2>Input Nilai & Kelulusan</h2>
                <p>Tentukan status diterima, cadangan, atau tidak lulus berdasarkan nilai dan passing grade.</p>
            </div>
            <div class="button-row">
                <button class="button-secondary">Preview Publikasi</button>
                <button class="button">Terbitkan Pengumuman</button>
            </div>
        </div>

        <div class="filter-grid" style="margin: 20px 0;">
            <select class="select-field"><option>Gelombang 2</option></select>
            <select class="select-field"><option>Semua Jalur</option></select>
            <select class="select-field"><option>Semua Status</option></select>
            <input class="input-field" type="text" placeholder="Cari nama atau no pendaftaran">
            <button class="button-secondary">Export PDF</button>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No Pendaftaran</th>
                        <th>Nama</th>
                        <th>Jalur</th>
                        <th>Nilai Ujian</th>
                        <th>Nilai Rata-rata</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['results'] as $result)
                        <tr>
                            <td>{{ $result['registration_no'] }}</td>
                            <td>{{ $result['name'] }}</td>
                            <td>{{ $result['path'] }}</td>
                            <td>{{ $result['exam_score'] }}</td>
                            <td>{{ $result['average_score'] }}</td>
                            <td><x-badge-status :value="$result['status']" /></td>
                            <td>
                                <div class="table-actions">
                                    <button class="button-ghost">Diterima</button>
                                    <button class="button-ghost">Cadangan</button>
                                    <button class="button-ghost">Tidak Lulus</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
