<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data 1: Bali
        Package::create([
            'title' => 'Pulau Bali Exotic',
            'slug' => 'pulau-bali-exotic',
            'location' => 'Bali, Indonesia',
            'price' => 2500000,
            'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80',
            'description' => 'Nikmati keindahan pantai pasir putih, pura yang megah, dan budaya lokal yang kental di Pulau Dewata.'
        ]);

        // Data 2: Labuan Bajo
        Package::create([
            'title' => 'Labuan Bajo Sailing',
            'slug' => 'labuan-bajo-sailing',
            'location' => 'NTT, Indonesia',
            'price' => 4500000,
            'image' => 'https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?auto=format&fit=crop&w=800&q=80',
            'description' => 'Pengalaman tak terlupakan berlayar dengan kapal Phinisi dan melihat Komodo langsung di habitat aslinya.'
        ]);

        // Data 3: Raja Ampat
        Package::create([
            'title' => 'Raja Ampat Paradise',
            'slug' => 'raja-ampat-paradise',
            'location' => 'Papua, Indonesia',
            'price' => 7500000,
            'image' => 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=800&q=80',
            'description' => 'Surga bawah laut terbaik di dunia. Cocok untuk kamu yang hobi diving dan mencari ketenangan.'
        ]);
    }
}
