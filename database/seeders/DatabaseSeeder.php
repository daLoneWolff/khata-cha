<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Development only. The demo seeder refuses to run when APP_ENV=production.
     */
    public function run(): void
    {
        $this->call(DemoSeeder::class);
    }
}
