<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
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
        // ── Create Admin User ──
        User::create([
            'name' => 'Arias',
            'email' => 'admin@onegaras.com',
            'password' => Hash::make('6015'),
            'role' => 'admin',
        ]);

        // ── Create Cashier User ──
        User::create([
            'name' => 'Cashier',
            'email' => 'cashier@onegaras.com',
            'password' => Hash::make('6015'),
            'role' => 'cashier',
        ]);

        // ── Create Categories ──
        $categories = [
            ['name' => 'Engine Parts', 'slug' => 'engine-parts'],
            ['name' => 'Electrical', 'slug' => 'electrical'],
            ['name' => 'Lubricants & Oils', 'slug' => 'lubricants-oils'],
            ['name' => 'Tires & Wheels', 'slug' => 'tires-wheels'],
            ['name' => 'Brake System', 'slug' => 'brake-system'],
            ['name' => 'Accessories', 'slug' => 'accessories'],
            ['name' => 'Filters', 'slug' => 'filters'],
            ['name' => 'Suspension', 'slug' => 'suspension'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // ── Sample Customers ──
        $customers = [
            ['name'=>'Juan dela Cruz', 'phone'=>'09171234567', 'address'=>'Cebu City'],
            ['name'=>'Maria Santos',   'phone'=>'09281234567', 'address'=>'Mandaue City'],
            ['name'=>'Pedro Reyes',    'phone'=>'09091234567', 'address'=>'Lapu-Lapu City'],
        ];

        foreach ($customers as $c) { 
            Customer::create($c); 
        }

        // ── Import Products from CSV ──
        $this->call(ImportProductsSeeder::class);

        $this->command->info('✅ One Garas database seeded!');
        $this->command->info('👨‍💼 Admin Login: admin@onegaras.com | Password: 6015');
        $this->command->info('🛍️  Cashier Login: cashier@onegaras.com | Password: 6015');
    }
}
