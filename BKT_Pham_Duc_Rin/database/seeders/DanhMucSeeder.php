<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DanhMuc;

class DanhMucSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DanhMuc::create(['tan_danh_muc'=>'Điện thoại']);
        DanhMuc::create(['tan_danh_muc'=>'Máy Tính']);
    }
}
