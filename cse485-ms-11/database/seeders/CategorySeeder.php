<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Do dien tu', 'description' => 'Cac thiet bi dien tu, phu kien.'],
            ['name' => 'Thoi trang', 'description' => 'Quan ao, giay dep, phu kien thoi trang.'],
            ['name' => 'Gia dung', 'description' => 'Do dung trong nha.'],
            ['name' => 'Sach', 'description' => 'Sach van hoc, ky nang, giao khoa.'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
