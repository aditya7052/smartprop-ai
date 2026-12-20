<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Property::insert([
            [
                'title' => 'Luxury 3 BHK Park Facing Apartment',
                'location' => 'Dwarka Sector 12',
                'bhk' => 3,
                'price' => 18500000,
                'status' => 'available',
                'description' => 'Spacious 1800 sq ft flat near metro station with covered parking.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Modern 2 BHK Builder Floor',
                'location' => 'Dwarka Sector 6',
                'bhk' => 2,
                'price' => 11500000,
                'status' => 'available',
                'description' => 'Newly constructed, modular kitchen, gated society.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
