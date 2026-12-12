<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Horror',
            'Romance',
            'Fiction',
            'Adventure',
            'Fantasy',
            "Children's Reading",
            'Action',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        Category::whereNotIn('name', $categories)->whereDoesntHave('books')->delete();
    }
}
