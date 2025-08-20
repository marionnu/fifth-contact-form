<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\User::factory(5)->create();
        $this->call(CategoriesTableSeeder::class);
        \App\Models\Contact::factory(35)->create();
    }
}
