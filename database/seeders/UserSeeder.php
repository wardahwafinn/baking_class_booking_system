<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // forceCreate skips $fillable, so we can set 'role' here safely
        User::forceCreate([
            'name' => 'HOW Admin',
            'email' => 'admin@how.test',
            'phone' => '60123456789',
            'password' => 'password',   // hashed automatically by the 'hashed' cast
            'role' => 'admin',
        ]);

        User::forceCreate([
            'name' => 'Demo Customer',
            'email' => 'customer@how.test',
            'phone' => '60198765432',
            'password' => 'password',
            'role' => 'customer',
        ]);
    }
}
