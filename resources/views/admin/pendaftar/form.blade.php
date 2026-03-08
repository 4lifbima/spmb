@extends('layouts.app')

@section('content')
    <section class="surface-card">
        <div class="card-head">
            <div>
                <h2>{{ $mode === 'create' ? 'Form Pendaftar Baru' : 'Form Edit Pendaftar' }}</h2>
                <p>Form biodata, pendidikan, jalur, dan kontak yang mengikuti struktur aplikasi SPMB.</p>
            </div>
            <a href="{{ route('admin.pendaftar.index') }}" class="button-ghost">Kembali</a>
        </div>

        <form method="POST" action="{{ $mode === 'create' ? route('admin.pendaftar.store') : route('admin.pendaftar.update', $applicant) }}" class="form-grid">
            @csrf
            @if ($mode === 'edit')
                @method('PUT')
            @endif
            <div class="detail-list">
                <div><label>Tahun ajaran</label><select class="select-field" name="academic_year_id">@foreach ($academicYears as $year)<option value="{{ $year->id }}" @selected(old('academic_year_id', $applicant->academic_year_id) == $year->id)>{{ $year->name }}</option>@endforeach</select></div>
                <div><label>Gelombang</label><select class="select-field" name="wave_id">@foreach ($waves as $wave)<option value="{{ $wave->id }}" @selected(old('wave_id', $applicant->wave_id) == $wave->id)>{{ $wave->name }}</option>@endforeach</select></div>
                <div><label>Nama lengkap</label><input class="input-field" type="text" name="full_name" value="{{ old('full_name', $applicant->full_name) }}"></div>
                <div><label>NIK</label><input class="input-field" type="text" name="nik" value="{{ old('nik', $applicant->nik) }}"></div>
                <div><label>NISN</label><input class="input-field" type="text" name="nisn" value="{{ old('nisn', $applicant->nisn) }}"></div>
                <div><label>Tempat lahir</label><input class="input-field" type="text" name="birth_place" value="{{ old('birth_place', $applicant->birth_place) }}"></div>
                <div><label>Tanggal lahir</label><input class="input-field" type="date" name="birth_date" value="{{ old('birth_date', optional($applicant->birth_date)->format('Y-m-d')) }}"></div>
                <div><label>Jenis kelamin</label><select class="select-field" name="gender"><option value="L" @selected(old('gender', $applicant->gender) === 'L')>Laki-laki</option><option value="P" @selected(old('gender', $applicant->gender) === 'P')>Perempuan</option></select></div>
                <div><label>Agama</label><input class="input-field" type="text" name="religion" value="{{ old('religion', $applicant->religion) }}"></div>
                <div><label>Telepon</label><input class="input-field" type="text" name="phone" value="{{ old('phone', $applicant->phone) }}"></div>
                <div><label>Email</label><input class="input-field" type="email" name="email" value="{{ old('email', $applicant->email) }}"></div>
                <div><label>Alamat</label><textarea class="textarea-field" name="address">{{ old('address', $applicant->address) }}</textarea></div>
                <div><label>Kota/Kabupaten</label><input class="input-field" type="text" name="city" value="{{ old('city', $applicant->city) }}"></div>
                <div><label>Provinsi</label><input class="input-field" type="text" name="province" value="{{ old('province', $applicant->province) }}"></div>
                <div><label>Kode pos</label><input class="input-field" type="text" name="postal_code" value="{{ old('postal_code', $applicant->postal_code) }}"></div>
            </div>

            <div class="detail-list">
                <div><label>Jalur pendaftaran</label><select class="select-field" name="admission_path_id">@foreach ($paths as $path)<option value="{{ $path->id }}" @selected(old('admission_path_id', $applicant->admission_path_id) == $path->id)>{{ $path->name }}</option>@endforeach</select></div>
                <div><label>Asal sekolah</label><select class="select-field" name="school_id"><option value="">Pilih sekolah</option>@foreach ($schools as $school)<option value="{{ $school->id }}" @selected(old('school_id', $applicant->school_id) == $school->id)>{{ $school->name }}</option>@endforeach</select></div>
                <div><label>Tahun lulus</label><input class="input-field" type="text" name="graduation_year" value="{{ old('graduation_year', $applicant->graduation_year) }}"></div>
                <div><label>Nilai rata-rata</label><input class="input-field" type="text" name="average_score" value="{{ old('average_score', $applicant->average_score) }}"></div>
                <div><label>Prestasi</label><textarea class="textarea-field" name="achievement_notes">{{ old('achievement_notes', $applicant->achievement_notes) }}</textarea></div>
                <div><label>Nama ayah</label><input class="input-field" type="text" name="father_name" value="{{ old('father_name', $applicant->parent?->father_name) }}"></div>
                <div><label>Pekerjaan ayah</label><input class="input-field" type="text" name="father_job" value="{{ old('father_job', $applicant->parent?->father_job) }}"></div>
                <div><label>Nama ibu</label><input class="input-field" type="text" name="mother_name" value="{{ old('mother_name', $applicant->parent?->mother_name) }}"></div>
                <div><label>Pekerjaan ibu</label><input class="input-field" type="text" name="mother_job" value="{{ old('mother_job', $applicant->parent?->mother_job) }}"></div>
                <div><label>Telepon orang tua</label><input class="input-field" type="text" name="parent_phone" value="{{ old('parent_phone', $applicant->parent?->parent_phone) }}"></div>
                <div><label>Alamat orang tua</label><textarea class="textarea-field" name="parent_address">{{ old('parent_address', $applicant->parent?->parent_address) }}</textarea></div>
                <div class="button-row"><a class="button-secondary" href="{{ route('admin.pendaftar.index') }}">Batal</a><button class="button" type="submit">{{ $mode === 'create' ? 'Simpan Pendaftar' : 'Perbarui Data' }}</button></div>
            </div>
        </form>
    </section>
@endsection
