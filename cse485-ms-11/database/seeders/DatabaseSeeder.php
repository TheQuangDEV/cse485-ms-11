<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class, // phai chay truoc vi Product can category_id
            ProductSeeder::class,
        ]);
    }
}
