<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SpmbDemo;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.pengaturan.index', [
            'shared' => SpmbDemo::shared(),
            'data' => SpmbDemo::settings(),
            'pageTitle' => 'Pengaturan',
            'pageDescription' => 'Atur konfigurasi institusi, gelombang, passing grade, akun operator, dan log aktivitas.',
            'breadcrumbs' => ['Pengaturan'],
        ]);
    }
}
