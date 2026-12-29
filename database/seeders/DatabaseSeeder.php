<?php

namespace Database\Seeders;

use App\Models\Mood;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Happy', 'Tired', 'Stressed', 'Adventurous', 'Lazy'] as $name) {
            Mood::firstOrCreate(['name' => $name]);
        }
    }
}
