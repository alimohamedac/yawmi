<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * على السيرفر: الأساسيات بس (الأقسام + الروتين).
     * محلي / تست: الأساسيات + بيانات تجريبية + حساب demo@yawmi.test.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->call([EssentialsSeeder::class, OfficeSeeder::class]);

            return;
        }

        $this->call([DashboardSeeder::class, OfficeSeeder::class]);
    }
}
