<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// Akun demo Pemilik dan Staf.
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Dua akun demo dengan hak akses berbeda (password: password)
        User::create(['name' => 'Pemilik Petak25', 'email' => 'pemilik@petak25.test', 'role' => 'pemilik', 'password' => 'password']);
        User::create(['name' => 'Staf Petak25', 'email' => 'staf@petak25.test', 'role' => 'staf', 'password' => 'password']);
    }
}
