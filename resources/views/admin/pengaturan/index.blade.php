@extends('layouts.app')

@section('content')
    <section class="settings-grid">
        <div class="detail-tabs">
            <button class="detail-tab is-active">Institusi</button>
            <button class="detail-tab">Gelombang</button>
            <button class="detail-tab">Jalur</button>
            <button class="detail-tab">Persyaratan</button>
            <button class="detail-tab">User Management</button>
            <button class="detail-tab">Log Aktivitas</button>
        </div>
    </section>

    <section class="content-grid">
        <article class="surface-card">
            <div class="card-head">
                <div>
                    <h2>Konfigurasi Umum</h2>
                    <p>Pengaturan utama institusi dan penerimaan aktif.</p>
                </div>
                <button class="button">Simpan Perubahan</button>
            </div>

            <div class="detail-list">
                @foreach ($data['general'] as $label => $value)
                    <div>
                        <label>{{ $label }}</label>
                        <input class="input-field" type="text" value="{{ $value }}">
                    </div>
                @endforeach
            </div>
        </article>

        <div class="stack-grid">
            <article class="surface-card">
                <div class="card-head">
                    <div>
                        <h2>User Management</h2>
                        <p>Akun operator dan role akses.</p>
                    </div>
                </div>
                <div class="detail-list">
                    @foreach ($data['users'] as $user)
                        <div class="detail-item">
                            <strong>{{ $user['name'] }}</strong>
                            <div class="table-muted">{{ $user['email'] }}</div>
                            <div style="margin-top: 8px;"><x-badge-status :value="$user['role']" /></div>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="surface-card">
                <div class="card-head">
                    <div>
                        <h2>Log Aktivitas</h2>
                        <p>Audit trail perubahan terbaru.</p>
                    </div>
                </div>
                <div class="detail-list">
                    @foreach ($data['logs'] as $log)
                        <div class="detail-item">
                            <strong>{{ $log['event'] }}</strong>
                            <div class="table-muted">{{ $log['time'] }}</div>
                        </div>
                    @endforeach
                </div>
            </article>
        </div>
    </section>
@endsection
