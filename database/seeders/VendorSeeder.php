<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        Vendor::create(['name' => 'Apple Store', 'email' => 'apple@vendor.com']);
        Vendor::create(['name' => 'Samsung Store', 'email' => 'samsung@vendor.com']);

        Product::create(['vendor_id' => 1, 'name' => 'iPhone', 'price' => 80000, 'stock' => 10]);
        Product::create(['vendor_id' => 2, 'name' => 'Galaxy', 'price' => 70000, 'stock' => 15]);
    }
}
