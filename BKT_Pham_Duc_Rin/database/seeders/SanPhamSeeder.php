<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SanPham;

class SanPhamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       sanPham::create([
                'ten_san_pham'=>'Iphone 17pro max',
                'gia'=>35000000,
                'danh_muc_id'=>1
       ]);

       sanPham::create([
                'ten_san_pham'=>'Lenovo FX3000',
                'gia'=>25500000,
                'danh_muc_id'=>2
       ]);
    }
}
