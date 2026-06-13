<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Menu;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Tante Misna',
            'email'    => 'admin@tante-misna.com',
            'phone'    => '081234567890',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'user@example.com',
            'phone'    => '089876543210',
            'address'  => 'Jl. Contoh No. 1, Jakarta',
            'password' => Hash::make('password123'),
            'role'     => 'user',
        ]);

        $menus = [
            ['nama_menu'=>'Nasi Rendang Sapi',      'harga'=>35000,'kategori'=>'makanan','deskripsi'=>'Rendang sapi empuk dimasak 3 jam dengan rempah khas Minang.'],
            ['nama_menu'=>'Nasi Ayam Bakar Kecap',  'harga'=>28000,'kategori'=>'makanan','deskripsi'=>'Ayam bakar muda bumbu kecap manis dengan lalapan segar.'],
            ['nama_menu'=>'Nasi Gulai Ikan',         'harga'=>27000,'kategori'=>'makanan','deskripsi'=>'Gulai ikan kakap santan kental dengan rempah pilihan.'],
            ['nama_menu'=>'Nasi Sayur Lodeh',        'harga'=>20000,'kategori'=>'makanan','deskripsi'=>'Sayur lodeh santan gurih dengan tempe goreng.'],
            ['nama_menu'=>'Nasi Dendeng Balado',     'harga'=>33000,'kategori'=>'makanan','deskripsi'=>'Dendeng sapi tipis renyah dengan bumbu balado pedas.'],
            ['nama_menu'=>'Lontong Sayur Padang',    'harga'=>22000,'kategori'=>'makanan','deskripsi'=>'Lontong kuah sayur padang dengan telur dan bawang goreng.'],
            ['nama_menu'=>'Es Teh Manis',             'harga'=>5000, 'kategori'=>'minuman','deskripsi'=>'Teh hitam segar dengan es batu.'],
            ['nama_menu'=>'Es Jeruk Peras',           'harga'=>8000, 'kategori'=>'minuman','deskripsi'=>'Jeruk lokal segar diperas langsung.'],
            ['nama_menu'=>'Air Mineral',               'harga'=>3000, 'kategori'=>'minuman','deskripsi'=>'Air mineral botol 600ml.'],
            ['nama_menu'=>'Perkedel Jagung (3 pcs)', 'harga'=>10000,'kategori'=>'snack',  'deskripsi'=>'Perkedel jagung manis gurih digoreng krispi.'],
            ['nama_menu'=>'Tempe Goreng (5 pcs)',    'harga'=>8000, 'kategori'=>'snack',  'deskripsi'=>'Tempe goreng renyah bumbu tipis.'],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}