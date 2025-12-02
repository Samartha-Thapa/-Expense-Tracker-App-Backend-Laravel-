<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       
    $categories = [
        ['name' => 'Food & Dining', 'color' => 'bg-chart-1', 'icon' => '🍔'],
        ['name' => 'Transportation', 'color' => 'bg-chart-2', 'icon' => '🚗'],
        ['name' => 'Entertainment', 'color' => 'bg-chart-3', 'icon' => '🎬'],
        ['name' => 'Utilities', 'color' => 'bg-chart-4', 'icon' => '💡'],
        ['name' => 'Shopping', 'color' => 'bg-chart-5', 'icon' => '🛍️'],
        ['name' => 'Healthcare', 'color' => 'bg-primary', 'icon' => '⚕️'],
    ];

    foreach ($categories as $category) {
        DB::table('categories')->insert(array_merge($category, [
            'created_at' => now(),
            'updated_at' => now(),
        ]));
    }
    }
}
