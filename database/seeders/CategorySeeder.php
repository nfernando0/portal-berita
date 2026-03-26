<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cat = Category::create([
            'name' => 'programming',
            'desc' => 'Programming'
        ]);
        $cat = Category::create([
            'name' => 'gaming',
            'desc' => 'Gaming'
        ]);
        $cat = Category::create([
            'name' => 'food',
            'desc' => 'Food'
        ]);
    }
}
