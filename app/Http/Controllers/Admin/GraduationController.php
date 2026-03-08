<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SpmbDemo;
use Illuminate\View\View;

class GraduationController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.kelulusan.index', [
            'shared' => SpmbDemo::shared(),
            'data' => SpmbDemo::graduation(),
            'pageTitle' => 'Pengumuman Kelulusan',
            'pageDescription' => 'Pantau nilai akhir, rekomendasi passing grade, dan status kelulusan untuk tiap pendaftar.',
            'breadcrumbs' => ['Kelulusan'],
        ]);
    }
}
