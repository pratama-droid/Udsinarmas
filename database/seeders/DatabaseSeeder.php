<?php
namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@sinarmas.test'],
            ['name' => 'Pemilik UD. Sinar Mas', 'password' => Hash::make('admin123')]);
        User::updateOrCreate(['email' => 'kasir@sinarmas.test'],
            ['name' => 'Kasir', 'password' => Hash::make('kasir123')]);

        $data = [
            ['8991001000011','Kampas Rem Depan Honda Beat','Rem','Honda Beat',35000,48000,20,5,'A1'],
            ['8991001000028','Kampas Rem Belakang Yamaha Mio','Rem','Yamaha Mio',30000,42000,15,5,'A2'],
            ['8991001000035','Busi NGK CPR9EA-9','Kelistrikan','Universal',18000,27000,40,10,'B1'],
            ['8991001000042','Rantai Keteng + Gear Set Supra X','Transmisi','Honda Supra X',140000,185000,8,3,'C1'],
            ['8991001000059','V-Belt Honda Vario 125','Transmisi','Honda Vario',85000,115000,3,5,'C2'],
            ['8991001000066','Filter Udara Yamaha NMAX','Filter','Yamaha NMAX',45000,65000,0,4,'D1'],
            ['8991001000073','Oli Mesin 0.8L MPX2','Oli','Honda Matic',42000,55000,50,12,'E1'],
            ['8991001000080','Aki Yuasa YTZ5S','Kelistrikan','Universal',165000,210000,6,3,'B2'],
            ['8991001000097','Ban Luar 80/90-14 Tubeless','Ban','Universal',130000,170000,4,4,'F1'],
            ['8991001000103','Lampu Depan LED H6','Kelistrikan','Universal',25000,40000,22,6,'B3'],
        ];
        foreach ($data as [$kode,$nama,$kat,$merek,$beli,$jual,$stok,$min,$rak]) {
            Product::updateOrCreate(['kode' => $kode], [
                'nama'=>$nama,'kategori'=>$kat,'merek_motor'=>$merek,'harga_beli'=>$beli,
                'harga_jual'=>$jual,'stok'=>$stok,'stok_minimum'=>$min,'lokasi_rak'=>$rak,
            ]);
        }
    }
}
