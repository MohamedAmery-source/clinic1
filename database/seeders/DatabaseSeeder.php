<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            \Database\Seeders\SpecialtySeeder::class,
            \Database\Seeders\DoctorSeeder::class,
        ]);
    }
}