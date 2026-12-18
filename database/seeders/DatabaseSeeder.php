<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // `php artisan migrate --seed` creates the admin account, demo students and demo history.
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            DemoDataSeeder::class,
            HistoryDataSeeder::class,
        ]);
    }
}
