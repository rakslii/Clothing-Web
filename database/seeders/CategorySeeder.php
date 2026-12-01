<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'T-Shirts',
                'slug' => 't-shirts',
                'description' => 'Heavyweight garment-dyed cotton jersey and archival graphic tees.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Shirts',
                'slug' => 'shirts',
                'description' => 'Boxy shirting, washed poplin silhouettes, and raw-hem overshirts.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Outerwear',
                'slug' => 'outerwear',
                'description' => 'Deconstructed canvas work jackets, washed fleece, and layered coats.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Pants',
                'slug' => 'pants',
                'description' => 'Wide-leg selvedge denim, tailored wool-blend trousers, and utility cuts.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'description' => 'Distressed headwear, woven scarves, and utilitarian archival objects.',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category + ['is_active' => true]
            );
        }
    }
}
