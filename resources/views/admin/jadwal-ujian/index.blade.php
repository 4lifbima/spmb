@extends('layouts.app')

@section('content')
    <section class="surface-card">
        <div class="section-head">
            <div>
                <h2>Kalender Ujian</h2>
                <p>Kalender bulanan untuk sesi ujian, pengawas, dan distribusi peserta.</p>
            </div>
            <div class="button-row">
                <button class="button-secondary">Atur Ruangan</button>
            </div>
        </div>

        <div id="examCalendar" data-events='@json($calendarEvents)'></div>
    </section>

    <section class="surface-card">
        <div class="card-head">
            <div>
                <h2>Form Jadwal Ujian</h2>
                <p>Tambah sesi ujian baru dengan ruang, pengawas, dan kuota.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.jadwal-ujian.store') }}" class="form-grid">
            @csrf
            <div class="detail-list">
                <div><label>Tahun ajaran</label><select class="select-field" name="academic_year_id">@foreach ($academicYears as $year)<option value="{{ $year->id }}">{{ $year->name }}</option>@endforeach</select></div>
                <div><label>Gelombang</label><select class="select-field" name="wave_id">@foreach ($waves as $wave)<option value="{{ $wave->id }}">{{ $wave->name }}</option>@endforeach</select></div>
                <div><label>Judul sesi</label><input class="input-field" type="text" name="title" required></div>
                <div><label>Ruang</label><select class="select-field" name="exam_room_id">@foreach ($rooms as $room)<option value="{{ $room->id }}">{{ $room->name }} ({{ $room->capacity }})</option>@endforeach</select></div>
            </div>
            <div class="detail-list">
                <div><label>Tanggal ujian</label><input class="input-field" type="date" name="exam_date" required></div>
                <div><label>Waktu mulai</label><input class="input-field" type="time" name="start_time" required></div>
                <div><label>Waktu selesai</label><input class="input-field" type="time" name="end_time" required></div>
                <div><label>Pengawas</label><input class="input-field" type="text" name="supervisor_name"></div>
                <div><label>Kuota</label><input class="input-field" type="number" name="quota" min="1" required></div>
                <div><label>Status</label><select class="select-field" name="status"><option value="draft">Draft</option><option value="published">Published</option><option value="finished">Finished</option><option value="canceled">Canceled</option></select></div>
                <div><label>Catatan</label><textarea class="textarea-field" name="notes"></textarea></div>
                <div class="button-row"><span></span><button class="button" type="submit">Simpan Jadwal</button></div>
            </div>
        </form>
    </section>

    <section class="table-card">
        <div class="card-head">
            <div>
                <h2>Daftar Sesi Ujian</h2>
                <p>Kontrol operasional sesi dan jumlah peserta per ruang.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Ruang</th>
                        <th>Pengawas</th>
                        <th>Peserta</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schedules as $schedule)
                        <tr>
                            <td>{{ $schedule->exam_date?->format('d M Y') }}</td>
                            <td>{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</td>
                            <td>{{ $schedule->room?->name }}</td>
                            <td>{{ $schedule->supervisor_name }}</td>
                            <td>{{ $schedule->quota }}</td>
                            <td><x-badge-status :value="ucfirst($schedule->status)" /></td>
                            <td>
                                <details>
                                    <summary class="button-ghost">Edit</summary>
                                    <form method="POST" action="{{ route('admin.jadwal-ujian.update', $schedule) }}" class="detail-list" style="margin-top: 12px;">
                                        @csrf
                                        @method('PUT')
                                        <select class="select-field" name="academic_year_id">@foreach ($academicYears as $year)<option value="{{ $year->id }}" @selected($schedule->academic_year_id == $year->id)>{{ $year->name }}</option>@endforeach</select>
                                        <select class="select-field" name="wave_id">@foreach ($waves as $wave)<option value="{{ $wave->id }}" @selected($schedule->wave_id == $wave->id)>{{ $wave->name }}</option>@endforeach</select>
                                        <select class="select-field" name="exam_room_id">@foreach ($rooms as $room)<option value="{{ $room->id }}" @selected($schedule->exam_room_id == $room->id)>{{ $room->name }}</option>@endforeach</select>
                                        <input class="input-field" type="text" name="title" value="{{ $schedule->title }}">
                                        <input class="input-field" type="date" name="exam_date" value="{{ $schedule->exam_date?->format('Y-m-d') }}">
                                        <input class="input-field" type="time" name="start_time" value="{{ substr($schedule->start_time, 0, 5) }}">
                                        <input class="input-field" type="time" name="end_time" value="{{ substr($schedule->end_time, 0, 5) }}">
                                        <input class="input-field" type="text" name="supervisor_name" value="{{ $schedule->supervisor_name }}">
                                        <input class="input-field" type="number" name="quota" value="{{ $schedule->quota }}">
                                        <select class="select-field" name="status"><option value="draft" @selected($schedule->status === 'draft')>Draft</option><option value="published" @selected($schedule->status === 'published')>Published</option><option value="finished" @selected($schedule->status === 'finished')>Finished</option><option value="canceled" @selected($schedule->status === 'canceled')>Canceled</option></select>
                                        <textarea class="textarea-field" name="notes">{{ $schedule->notes }}</textarea>
                                        <div class="button-row">
                                            <button class="button-secondary" type="submit">Update</button>
                                        </div>
                                    </form>
                                    <form method="POST" action="{{ route('admin.jadwal-ujian.destroy', $schedule) }}" onsubmit="return confirm('Hapus jadwal ujian ini?')" style="margin-top: 12px;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button-ghost" type="submit">Hapus</button>
                                    </form>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="table-muted">Belum ada jadwal ujian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 18px;">{{ $schedules->links() }}</div>
    </section>
@endsection
