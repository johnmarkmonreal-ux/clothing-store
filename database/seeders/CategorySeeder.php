<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

// Seeds CATEGORIES ONLY. Products must still be uploaded by you through the form.
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'T-Shirts', 'Jeans & Denim', 'Jackets & Hoodies', 'Dresses & Skirts', 'Shorts & Pants', 'Accessories',
        ] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
