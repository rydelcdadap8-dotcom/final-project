<?php

namespace Database\Seeders;

use App\Models\Pet;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@petshop.test'],
            ['name' => 'Admin User', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'staff@petshop.test'],
            ['name' => 'Cashier Staff', 'password' => Hash::make('password'), 'role' => 'staff']
        );

        User::updateOrCreate(
            ['email' => 'customer@petshop.test'],
            ['name' => 'Customer User', 'password' => Hash::make('password'), 'role' => 'customer']
        );

        $supplier = Supplier::updateOrCreate(
            ['name' => 'Happy Paws Supplies'],
            ['contact' => '0917-555-1234']
        );

        $groomingSupplier = Supplier::updateOrCreate(
            ['name' => 'Clean Coat Grooming'],
            ['contact' => '0928-333-7788']
        );

        $healthSupplier = Supplier::updateOrCreate(
            ['name' => 'Healthy Tails Veterinary Supply'],
            ['contact' => '0906-222-4411']
        );

        Product::updateOrCreate(['name' => 'Premium Dog Food'], ['supplier_id' => $supplier->id, 'category' => 'Food', 'price' => 850, 'quantity' => 12]);
        Product::updateOrCreate(['name' => 'Cat Litter'], ['supplier_id' => $supplier->id, 'category' => 'Hygiene', 'price' => 320, 'quantity' => 5]);
        Product::updateOrCreate(['name' => 'Pet Shampoo'], ['supplier_id' => $groomingSupplier->id, 'category' => 'Grooming', 'price' => 180, 'quantity' => 10]);
        Product::updateOrCreate(['name' => 'Puppy Training Pads'], ['supplier_id' => $supplier->id, 'category' => 'Hygiene', 'price' => 260, 'quantity' => 18]);
        Product::updateOrCreate(['name' => 'Chew Rope Toy'], ['supplier_id' => $supplier->id, 'category' => 'Toy', 'price' => 145, 'quantity' => 20]);
        Product::updateOrCreate(['name' => 'Cat Feather Wand'], ['supplier_id' => $supplier->id, 'category' => 'Toy', 'price' => 120, 'quantity' => 16]);
        Product::updateOrCreate(['name' => 'Dog Multivitamins'], ['supplier_id' => $healthSupplier->id, 'category' => 'Medicine', 'price' => 420, 'quantity' => 9]);
        Product::updateOrCreate(['name' => 'Flea and Tick Spray'], ['supplier_id' => $healthSupplier->id, 'category' => 'Medicine', 'price' => 390, 'quantity' => 7]);
        Product::updateOrCreate(['name' => 'Grooming Brush'], ['supplier_id' => $groomingSupplier->id, 'category' => 'Grooming', 'price' => 210, 'quantity' => 14]);
        Product::updateOrCreate(['name' => 'Bird Seed Mix'], ['supplier_id' => $supplier->id, 'category' => 'Food', 'price' => 160, 'quantity' => 25]);
        Product::updateOrCreate(['name' => 'Fish Flakes'], ['supplier_id' => $supplier->id, 'category' => 'Food', 'price' => 130, 'quantity' => 22]);

        Pet::updateOrCreate(['name' => 'Buddy'], ['breed' => 'Shih Tzu', 'price' => 7500, 'quantity' => 1]);
        Pet::updateOrCreate(['name' => 'Milo'], ['breed' => 'Persian Cat', 'price' => 6200, 'quantity' => 1]);
    }
}
