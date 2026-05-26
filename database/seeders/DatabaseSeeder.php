<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FoodStall;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Cart;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Admin account
        User::create([
            'name' => 'Silago Court Admin',
            'email' => 'admin@silagofoodcourt.com',
            'password' => Hash::make('adminpassword123'),
            'role' => 'admin',
            'phone' => '+63 912 345 6789'
        ]);

        // 2. Seed Client test profiles
        $c1 = User::create([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone' => '+63 918 765 4321',
            'table_number' => 'Table 4'
        ]);
        Cart::create(['user_id' => $c1->id]);

        $c2 = User::create([
            'name' => 'Maria Santos',
            'email' => 'maria@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone' => '+63 927 987 6543',
            'table_number' => 'Table 12'
        ]);
        Cart::create(['user_id' => $c2->id]);

        // 3. Seed Food Merchants
        $stall1 = FoodStall::create([
            'name' => "Nene's Lutong Bahay",
            'owner' => 'Nene Valenzuela',
            'tagline' => 'Authentic Filipino comfort meals cooked with love',
            'image_path' => 'stalls/lutong_bahay.jpg',
            'status' => 'active'
        ]);

        User::create([
            'name' => 'Nene Valenzuela',
            'email' => 'nene@silagofoodcourt.com',
            'password' => Hash::make('merchant123'),
            'role' => 'merchant',
            'phone' => '+63 945 111 2222',
            'food_stall_id' => $stall1->id
        ]);

        $stall2 = FoodStall::create([
            'name' => 'Silago Sizzlers & Grill',
            'owner' => 'Chef Rodolfo',
            'tagline' => 'Hot plates loaded with garlic rice and savory sizzlers',
            'image_path' => 'stalls/sizzlers.jpg',
            'status' => 'active'
        ]);

        User::create([
            'name' => 'Chef Rodolfo',
            'email' => 'rodolfo@silagofoodcourt.com',
            'password' => Hash::make('merchant123'),
            'role' => 'merchant',
            'phone' => '+63 945 333 4444',
            'food_stall_id' => $stall2->id
        ]);

        // 4. Seed Categories
        $catRice = Category::create(['name' => 'Rice Meals', 'description' => 'Satisfying main courses with rice']);
        $catSiz = Category::create(['name' => 'Sizzlers', 'description' => 'Served hot on iron skillet plates']);
        $catDessert = Category::create(['name' => 'Desserts', 'description' => 'Sweet traditional native delicacies']);

        // 5. Seed Menu Listings
        MenuItem::create([
            'food_stall_id' => $stall1->id,
            'category_id' => $catRice->id,
            'name' => 'Classic Pork Adobo',
            'description' => 'Pork belly braised in vinegar, soy sauce, garlic and peppercorns. Served with rice.',
            'price' => 145.00,
            'image_path' => 'menu/pork_adobo.jpg',
            'is_available' => true
        ]);

        MenuItem::create([
            'food_stall_id' => $stall2->id,
            'category_id' => $catSiz->id,
            'name' => 'Sizzling Pork Sisig',
            'description' => 'Minced pork cheeks seasoned with calamansi and chili. Served with egg and garlic rice.',
            'price' => 155.00,
            'image_path' => 'menu/sisig.jpg',
            'is_available' => true
        ]);

        MenuItem::create([
            'food_stall_id' => $stall1->id,
            'category_id' => $catDessert->id,
            'name' => 'Classic Halo-Halo',
            'description' => 'Shaved ice layered with sweetened fruits, beans, leche flan, topped with ube ice cream.',
            'price' => 110.00,
            'image_path' => 'menu/halohalo.jpg',
            'is_available' => true
        ]);
    }
}
