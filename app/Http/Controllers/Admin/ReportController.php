<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SpmbDemo;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.laporan.index', [
            'shared' => SpmbDemo::shared(),
            'data' => SpmbDemo::reports(),
            'pageTitle' => 'Laporan & Statistik',
            'pageDescription' => 'Pusat rekap data pendaftaran, verifikasi, ujian, kelulusan, dan demografi beserta export dokumen.',
            'breadcrumbs' => ['Laporan'],
        ]);
    }
}
