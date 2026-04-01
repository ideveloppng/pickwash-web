<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vendor;
use App\Models\Service;
use App\Models\ServiceItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Test Customer
        User::factory()->create([
            'name' => 'John Doe',
            'email' => 'test@example.com',
            'phone' => '08012345678',
            'password' => bcrypt('password'),
        ]);

        // Abuja Locations with actual coordinates
        $locations = [
            ['name' => 'Lumiere Premium Wash', 'dist' => 'Maitama', 'lat' => 9.0778, 'lng' => 7.4950],
            ['name' => 'Regal Fabric Care', 'dist' => 'Wuse II', 'lat' => 9.0720, 'lng' => 7.4760],
            ['name' => 'Pristine Hub', 'dist' => 'Garki', 'lat' => 9.0430, 'lng' => 7.4880],
            ['name' => 'The Steam Suite', 'dist' => 'Jabi', 'lat' => 9.0650, 'lng' => 7.4320],
            ['name' => 'Asokoro Luxury', 'dist' => 'Asokoro', 'lat' => 9.0350, 'lng' => 7.5180],
        ];

        foreach ($locations as $index => $loc) {
            $user = User::factory()->create([
                'email' => "owner" . ($index + 1) . "@pickwash.com",
                'password' => bcrypt('password'),
            ]);

            $vendor = Vendor::create([
                'user_id' => $user->id,
                'name' => $loc['name'],
                'slug' => Str::slug($loc['name']),
                'address' => $loc['dist'] . ', Abuja',
                'location_district' => $loc['dist'],
                'lat' => $loc['lat'],
                'lng' => $loc['lng'],
                'rating' => 4.8,
                'delivery_base_fee' => 500,
                'delivery_fee_per_km' => 100
            ]);

            $s = Service::create(['vendor_id' => $vendor->id, 'name' => 'Wash & Iron', 'price' => 0, 'icon' => 'water']);
            ServiceItem::create(['service_id' => $s->id, 'clothing_type' => 'Shirt', 'price_colored' => 1200, 'price_white' => 1000]);
        }
    }
}