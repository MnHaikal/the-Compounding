<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AssetClassSeeder::class,
            HistoricalCrisisSeeder::class,
            ValuationCaseSeeder::class,
            DemoUserSeeder::class,
        ]);
    }
}
