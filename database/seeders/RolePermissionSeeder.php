<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',
            'pendaftar.view',
            'pendaftar.create',
            'pendaftar.update',
            'pendaftar.delete',
            'pendaftar.export',
            'verifikasi.view',
            'verifikasi.process',
            'ujian.view',
            'ujian.create',
            'ujian.update',
            'ujian.absensi',
            'kelulusan.view',
            'kelulusan.process',
            'kelulusan.publish',
            'sekolah.view',
            'sekolah.create',
            'sekolah.update',
            'sekolah.delete',
            'laporan.view',
            'laporan.export',
            'pengaturan.view',
            'pengaturan.update',
            'user-management.view',
            'user-management.create',
            'user-management.update',
            'user-management.delete',
            'audit-log.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $verifikator = Role::firstOrCreate(['name' => 'operator-verifikasi']);
        $ujian = Role::firstOrCreate(['name' => 'operator-ujian']);
        $viewer = Role::firstOrCreate(['name' => 'viewer']);

        $superAdmin->syncPermissions($permissions);
        $admin->syncPermissions(array_diff($permissions, ['user-management.delete']));
        $verifikator->syncPermissions(['dashboard.view', 'pendaftar.view', 'verifikasi.view', 'verifikasi.process']);
        $ujian->syncPermissions(['dashboard.view', 'ujian.view', 'ujian.create', 'ujian.update', 'ujian.absensi', 'kelulusan.view', 'kelulusan.process']);
        $viewer->syncPermissions(['dashboard.view', 'pendaftar.view', 'laporan.view']);
    }
}
