<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category; // Nhớ thêm dòng use này

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Ban phim', 'description' => 'Các loại bàn phím'],
            ['name' => 'Chuot', 'description' => 'Các loại chuột máy tính'],
            ['name' => 'Man hinh', 'description' => 'Màn hình độ phân giải cao']
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}