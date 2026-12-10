<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tiap seeder dikerjakan anggota berbeda; seeder yang belum di-push dilewati dulu.
        foreach ([UserSeeder::class, MenuSeeder::class, MejaSeeder::class] as $seeder) {
            if (class_exists($seeder)) $this->call($seeder);
        }
    }
}
