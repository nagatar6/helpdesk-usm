<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (class_exists(LatihanSeeder::class)) {
            $this->call(LatihanSeeder::class);
        }
    }
}