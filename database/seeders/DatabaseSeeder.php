<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create categories
        Category::create(['name' => 'Elektronik', 'description' => 'Produk elektronik']);
        Category::create(['name' => 'Pakaian', 'description' => 'Produk pakaian']);
        Category::create(['name' => 'Makanan', 'description' => 'Produk makanan']);
        Category::create(['name' => 'Furniture', 'description' => 'Produk furniture']);

        // Create super admin user
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@inventory.local',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'phone' => '08111111111',
            'address' => 'Jl. Super Admin No. 1'
        ]);

        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@inventory.local',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '08123456789',
            'address' => 'Jl. Admin No. 1'
        ]);

        // Create warehouse user
        User::create([
            'name' => 'Warehouse Staff',
            'email' => 'warehouse@inventory.local',
            'password' => Hash::make('password'),
            'role' => 'warehouse',
            'phone' => '08987654321',
            'address' => 'Jl. Gudang No. 2'
        ]);
    }
}
