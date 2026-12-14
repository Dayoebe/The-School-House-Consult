<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);
        $this->call(SiteContentSeeder::class);
        $this->call(SparkTeacherAcademySeeder::class);
    }
}
