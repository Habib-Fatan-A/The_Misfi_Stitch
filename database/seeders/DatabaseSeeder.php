<?php

namespace Database\Seeders;

use App\Models\UserSeeders;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(class: UserSeeder::class);
        $this->call(class: barangSeeder::class);
        $this->call(class: JenisBarangSeeder::class);
        $this->call(class: PenjualanSeeder::class);
        $this->call(class: DetailPenjualanSeeder::class);
    }
}
