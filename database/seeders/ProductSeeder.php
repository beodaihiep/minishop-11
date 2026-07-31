<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Lấy ID của các danh mục vừa tạo ở trên
        $catBanPhim = Category::where('name', 'Ban phim')->first()->id;
        $catChuot   = Category::where('name', 'Chuot')->first()->id;
        $catManHinh = Category::where('name', 'Man hinh')->first()->id;

        // 2. Chèn 8 SKU CORE cố định
        $coreProducts = [
            ['category_id' => $catBanPhim, 'sku' => 'CORE-BP01', 'name' => 'Bàn phím cơ X', 'price' => 1500000, 'qty' => 10],
            ['category_id' => $catBanPhim, 'sku' => 'CORE-BP02', 'name' => 'Bàn phím văn phòng Y', 'price' => 500000, 'qty' => 20],
            ['category_id' => $catBanPhim, 'sku' => 'CORE-BP03', 'name' => 'Bàn phím Bluetooth', 'price' => 1200000, 'qty' => 12],
            ['category_id' => $catChuot, 'sku' => 'CORE-CH01', 'name' => 'Chuột Gaming Z', 'price' => 800000, 'qty' => 15],
            ['category_id' => $catChuot, 'sku' => 'CORE-CH02', 'name' => 'Chuột không dây A', 'price' => 300000, 'qty' => 25],
            ['category_id' => $catManHinh, 'sku' => 'CORE-MH01', 'name' => 'Màn hình 24 inch', 'price' => 3000000, 'qty' => 5],
            ['category_id' => $catManHinh, 'sku' => 'CORE-MH02', 'name' => 'Màn hình 27 inch', 'price' => 4500000, 'qty' => 8],
            ['category_id' => $catManHinh, 'sku' => 'CORE-MH03', 'name' => 'Màn hình 32 inch', 'price' => 7000000, 'qty' => 3],
        ];

        foreach ($coreProducts as $prod) {
            Product::create($prod);
        }

        // 3. Chèn 20 sản phẩm ngẫu nhiên bằng Faker
        $categoryIds = [$catBanPhim, $catChuot, $catManHinh];
        
        for ($i = 0; $i < 20; $i++) {
            Product::create([
                'category_id' => fake()->randomElement($categoryIds),
                'sku' => fake()->unique()->numerify('FAK-SKU-####'), // Đảm bảo mã FAK không trùng nhau
                'name' => fake()->words(3, true),
                'price' => fake()->numberBetween(100000, 9000000),
                'qty' => fake()->numberBetween(1, 15),
                'description' => fake()->sentence()
            ]);
        }
    }
}