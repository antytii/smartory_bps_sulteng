<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            'Device', 'Furniture',
        ];

        foreach ($data as $item) {
            Category::create(['Kategori' => $item]);
        }
    }
}
