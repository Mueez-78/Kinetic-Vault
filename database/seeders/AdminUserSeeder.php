<?php
//make acc for admin
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // create an acc for admin
        User::create([
            'name' => 'Admin',
            'username' => 'Super Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'), // Hash::make 
            'role' => 'admin',
            'phone_number' => '0123456789', 
        ]);
    }
}