<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Place; // Panggil model Place

class PlaceSeeder extends Seeder
{
    public function run(): void
    {
        Place::create([
            'name' => 'Gombyang Ikan Manyung Panorama',
            'address' => 'Karangsong, Kabupaten Indramayu, Jawa Barat',
            'latitude' => -6.315330, // Dummy koordinat presisi
            'longitude' => 108.330880,
            'description' => 'Kuliner khas pesisir dengan bumbu rempah kuning yang kaya rasa. Spot legendaris dekat pantai.',
            'main_image' => 'https://images.unsplash.com/photo-1574484284002-952d92456975?auto=format&fit=crop&q=80&w=600',
            'is_premium' => true, // Contoh warung yang beli paket B2B
        ]);

        Place::create([
            'name' => 'Empal Gentong H. Apud',
            'address' => 'Jl. Ir. H. Juanda No.24, Cirebon, Jawa Barat',
            'latitude' => -6.697440,
            'longitude' => 108.550880,
            'description' => 'Warung empal gentong legendaris dengan daging empuk dan kuah gurih khas yang dimasak menggunakan kayu bakar.',
            'main_image' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&q=80&w=600',
            'is_premium' => false,
        ]);
        
        Place::create([
            'name' => 'Nasi Jamblang Ibu Nur',
            'address' => 'Jl. Cangkring 2 No.34, Cirebon, Jawa Barat',
            'latitude' => -6.712100,
            'longitude' => 108.552400,
            'description' => 'Nasi khas dengan daun jati dan puluhan pilihan lauk pauk yang menggugah selera.',
            'main_image' => 'https://images.unsplash.com/photo-1564834724105-918b73d1b9e0?auto=format&fit=crop&q=80&w=600',
            'is_premium' => false,
        ]);
    }
}