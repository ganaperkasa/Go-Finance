<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Setting;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('GOFINANCE_EMAIL', 'ganaperkasa77@hmail.com')],
            ['name' => 'Pengemudi', 'password' => env('GOFINANCE_PASSWORD', 'password')]
        );

        foreach (['BBM', 'Makan', 'Parkir', 'Servis/Perawatan', 'Lainnya'] as $name) {
            Category::firstOrCreate(['type' => 'EXPENSE', 'name' => $name]);
        }

        Setting::put('app_name', 'GoFinance');
        Setting::put('reduce_motion', '0');
    }
}
