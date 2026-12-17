<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Safe to re-run: every seeder upserts its rows (updateOrCreate).
     */
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);
        $this->call(BlogPostSeeder::class);
        $this->call(FundingOptionSeeder::class);
        $this->call(IndustrySeeder::class);
    }
}
