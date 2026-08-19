<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Software Development',
            'Web Development',
            'Graphic Design',
            'Digital Marketing',
            'Sales',
            'Customer Support',
            'Accounting & Finance',
            'Human Resources',
        ];

        foreach ($categories as $name) {
            Category::create([
                'name' => $name,
                'slug' => \Illuminate\Support\Str::slug($name),
            ]);
        }
    }
}
