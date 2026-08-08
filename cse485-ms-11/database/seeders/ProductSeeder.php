<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $dienTu = Category::where('name', 'Do dien tu')->first();
        $thoiTrang = Category::where('name', 'Thoi trang')->first();
        $giaDung = Category::where('name', 'Gia dung')->first();

        $products = [
            ['category_id' => $dienTu->id, 'sku' => 'DT-001', 'name' => 'Tai nghe Bluetooth', 'price' => 350000, 'qty' => 20, 'description' => 'Tai nghe khong day, pin 20h.'],
            ['category_id' => $dienTu->id, 'sku' => 'DT-002', 'name' => 'Sac du phong 10000mAh', 'price' => 250000, 'qty' => 35, 'description' => 'Sac nhanh 2 cong USB.'],
            ['category_id' => $thoiTrang->id, 'sku' => 'TT-001', 'name' => 'Ao thun basic', 'price' => 150000, 'qty' => 50, 'description' => 'Chat cotton 100%.'],
            ['category_id' => $giaDung->id, 'sku' => 'GD-001', 'name' => 'Binh giu nhiet 500ml', 'price' => 180000, 'qty' => 15, 'description' => 'Giu nhiet 12h.'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
