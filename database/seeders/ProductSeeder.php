<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Helpers\ProductHelper;
use App\Models\Product;
use App\Models\User;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the vendor (created in UserSeeder)
        $vendor = User::where('email', 'vendor@example.com')->first();

        if (!$vendor) {
            $this->command->warn('⚠️ Vendor not found. Please run UserSeeder first.');
            return;
        }

        // Create products for this vendor
        Product::create([
            'product_code' => ProductHelper::generateProductCode(),
            'user_id' => $vendor->id,
            'name' => 'Sample Product 1',
            'description' => 'Description here',
            'price' => 100,
            'status' => 'approved',
        ]);

        Product::create([
            'product_code' => ProductHelper::generateProductCode(),
            'user_id' => $vendor->id,
            'name' => 'Sample Product 2',
            'description' => 'Another desc',
            'price' => 200,
            'status' => 'pending',
        ]);
    }
}
