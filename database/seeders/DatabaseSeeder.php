<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin User',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        \App\Models\User::firstOrCreate(
            ['email' => 'user@user.com'],
            [
                'name' => 'Regular User',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        $wear = \App\Models\Category::firstOrCreate(['name' => 'Wear', 'description' => 'Pet clothing and accessories']);
        $walk = \App\Models\Category::firstOrCreate(['name' => 'Walk', 'description' => 'Collars, leashes, and harnesses']);
        $travel = \App\Models\Category::firstOrCreate(['name' => 'Travel', 'description' => 'Car seats and carriers']);
        $living = \App\Models\Category::firstOrCreate(['name' => 'Living', 'description' => 'Beds, blankets, and bowls']);
        
        $products = [
            // WEAR
            ['name' => 'Luxury Pet Collar', 'price' => 40.00, 'stock' => 50, 'category_id' => $wear->id, 'image' => '/images/wear1.png'],
            ['name' => 'Designer Sweater', 'price' => 30.00, 'stock' => 20, 'category_id' => $wear->id, 'image' => '/images/wear2.png'],
            ['name' => 'Bow Tie Set', 'price' => 20.00, 'stock' => 100, 'category_id' => $wear->id, 'image' => '/images/wear3.png'],
            ['name' => 'Rain Jacket', 'price' => 50.00, 'stock' => 30, 'category_id' => $wear->id, 'image' => '/images/wear4.png'],
            ['name' => 'Party Dress', 'price' => 45.00, 'stock' => 15, 'category_id' => $wear->id, 'image' => '/images/w5.jpg'],
            ['name' => 'Winter Coat', 'price' => 60.00, 'stock' => 25, 'category_id' => $wear->id, 'image' => '/images/w6.jpg'],
            ['name' => 'Summer T-Shirt', 'price' => 25.00, 'stock' => 80, 'category_id' => $wear->id, 'image' => '/images/w7.jpg'],
            ['name' => 'Bandana Collection', 'price' => 15.00, 'stock' => 120, 'category_id' => $wear->id, 'image' => '/images/w8.jpg'],

            // WALK
            ['name' => 'Trailblazer Collar', 'price' => 21.00, 'stock' => 40, 'category_id' => $walk->id, 'image' => '/images/walk1.png'],
            ['name' => 'Bow Suspender Harness', 'price' => 58.00, 'stock' => 35, 'category_id' => $walk->id, 'image' => '/images/walk2.png'],
            ['name' => 'Comfort Recovery Harness', 'price' => 40.00, 'stock' => 10, 'category_id' => $walk->id, 'image' => '/images/walk3.png'],
            ['name' => 'Lilco Braided-Leash Moonbeam', 'price' => 58.00, 'stock' => 18, 'category_id' => $walk->id, 'image' => '/images/walk4.png'],
            ['name' => 'Reflective Safety Leash', 'price' => 58.00, 'stock' => 22, 'category_id' => $walk->id, 'image' => '/images/walk5.png'],
            ['name' => 'Adventure Dog Harness', 'price' => 58.00, 'stock' => 30, 'category_id' => $walk->id, 'image' => '/images/walk6.png'],
            ['name' => 'Bow Suspender Harness (Variant 1)', 'price' => 58.00, 'stock' => 12, 'category_id' => $walk->id, 'image' => '/images/walk7.jpg'],
            ['name' => 'Bow Suspender Harness (Variant 2)', 'price' => 58.00, 'stock' => 15, 'category_id' => $walk->id, 'image' => '/images/walk8.jpg'],

            // LIVING
            ['name' => 'Luxury Pet Bed', 'price' => 85.00, 'stock' => 8, 'category_id' => $living->id, 'image' => '/images/living1.png'],
            ['name' => 'Feeding Bowl Set', 'price' => 35.00, 'stock' => 45, 'category_id' => $living->id, 'image' => '/images/living2.png'],
            ['name' => 'Interactive Toy', 'price' => 25.00, 'stock' => 60, 'category_id' => $living->id, 'image' => '/images/living3.png'],
            ['name' => 'Pet Blanket', 'price' => 42.00, 'stock' => 55, 'category_id' => $living->id, 'image' => '/images/living4.png'],
            ['name' => 'Scratching Post', 'price' => 58.00, 'stock' => 20, 'category_id' => $living->id, 'image' => '/images/living5.png'],
            ['name' => 'Water Fountain', 'price' => 65.00, 'stock' => 15, 'category_id' => $living->id, 'image' => '/images/living6.png'],
            ['name' => 'Grooming Kit', 'price' => 45.00, 'stock' => 30, 'category_id' => $living->id, 'image' => '/images/li7.jpg'],
            ['name' => 'Calming Diffuser', 'price' => 38.00, 'stock' => 25, 'category_id' => $living->id, 'image' => '/images/li8.jpg'],

            // TRAVEL
            ['name' => 'Travel Carrier', 'price' => 95.00, 'stock' => 10, 'category_id' => $travel->id, 'image' => '/images/travel1.png'],
            ['name' => 'Car Seat Cover', 'price' => 45.00, 'stock' => 40, 'category_id' => $travel->id, 'image' => '/images/travel2.png'],
            ['name' => 'Portable Bowl', 'price' => 18.00, 'stock' => 80, 'category_id' => $travel->id, 'image' => '/images/travel3.png'],
            ['name' => 'Pet Backpack', 'price' => 78.00, 'stock' => 15, 'category_id' => $travel->id, 'image' => '/images/travel4.png'],
            ['name' => 'Travel Bed', 'price' => 52.00, 'stock' => 25, 'category_id' => $travel->id, 'image' => '/images/travel5.png'],
            ['name' => 'ID Tag Set', 'price' => 15.00, 'stock' => 100, 'category_id' => $travel->id, 'image' => '/images/travel6.png'],
            ['name' => 'Pet Seatbelt', 'price' => 22.00, 'stock' => 65, 'category_id' => $travel->id, 'image' => '/images/t7.jpg'],
            ['name' => 'Travel First Aid Kit', 'price' => 35.00, 'stock' => 30, 'category_id' => $travel->id, 'image' => '/images/t8.png'],
        ];

        foreach ($products as $product) {
            \App\Models\Product::firstOrCreate(
                ['name' => $product['name']],
                array_merge($product, ['description' => 'Premium pet product for your furry friend.'])
            );
        }
    }
}
