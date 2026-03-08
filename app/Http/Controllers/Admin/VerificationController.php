<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SpmbDemo;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.verifikasi.index', [
            'shared' => SpmbDemo::shared(),
            'data' => SpmbDemo::verification(),
            'pageTitle' => 'Verifikasi Berkas',
            'pageDescription' => 'Proses antrian dokumen, validasi lampiran, dan simpan catatan verifikasi secara terstruktur.',
            'breadcrumbs' => ['Verifikasi Berkas'],
        ]);
    }
}
