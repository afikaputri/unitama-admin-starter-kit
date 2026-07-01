<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
Setting::create([
    'app_name'=>'Admin Laravel',
    'copyright'=>'Admin Laravel || 2026',
    'login_title'=>'Admin Laravel',
    'description'=>'Panel admin utama (Root Admin) berbasis Laravel untuk mengelola seluruh konfigurasi aplikasi, manajemen pengguna, hak akses (roles), serta monitoring performa sistem secara aman dan efisien',
    'keyword'=>'Admin admin panel laravel, dashboard admin, root admin, sistem manajemen konten, aplikasi admin laravel, manajemen user, sistem monitoring, web aplikasi laravel, backoffice laravel',
]);
    }
}
