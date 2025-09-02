<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@kedas.com',
            'password' => Hash::make('password123'),
            'phone' => '08123456789',
        ]);
        $admin->assignRole('admin');

        $customer = User::create([
            'name' => 'John Doe',
            'email' => 'customer@kedas.com',
            'password' => Hash::make('password123'),
            'phone' => '08129876543',
        ]);
        $customer->assignRole('customer');
    }
}
