<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Facility;
use App\Models\Room;
use App\Models\RoomType;

class KosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['name' => 'Reguler Non-AC', 'description' => 'Kamar standar nyaman dengan kipas angin, kasur busa, dan lemari pakaian.'],
            ['name' => 'Standar AC', 'description' => 'Kamar sejuk dilengkapi AC, springbed ukuran single, meja belajar, dan lemari.'],
            ['name' => 'VIP Kamar Mandi Dalam', 'description' => 'Kamar luas dengan AC, kamar mandi dalam (water heater), springbed queen, dan TV.'],
            ['name' => 'Exclusive Pasutri', 'description' => 'Kamar ekstra luas khusus suami istri atau berdua dengan fasilitas lengkap.'],
        ];

        foreach ($types as $type) {
            RoomType::firstOrCreate(['name' => $type['name']], $type);
        }

        $facilities = [
            // Fasilitas Dalam Kamar (scope: room)
            ['name' => 'AC', 'icon' => 'cloud', 'scope' => 'room'],
            ['name' => 'Kamar Mandi Dalam', 'icon' => 'sparkles', 'scope' => 'room'],
            ['name' => 'Kasur Springbed', 'icon' => 'home', 'scope' => 'room'],
            ['name' => 'Lemari Pakaian', 'icon' => 'cube', 'scope' => 'room'],
            ['name' => 'Meja & Kursi Belajar', 'icon' => 'computer-desktop', 'scope' => 'room'],
            ['name' => 'Smart TV', 'icon' => 'tv', 'scope' => 'room'],
            ['name' => 'Water Heater', 'icon' => 'fire', 'scope' => 'room'],

            // Fasilitas Umum Kos (scope: general)
            ['name' => 'WiFi High Speed 100Mbps', 'icon' => 'wifi', 'scope' => 'general'],
            ['name' => 'Parkir Motor & Mobil', 'icon' => 'truck', 'scope' => 'general'],
            ['name' => 'CCTV 24 Jam', 'icon' => 'video-camera', 'scope' => 'general'],
            ['name' => 'Dapur & Kulkas Bersama', 'icon' => 'building-storefront', 'scope' => 'general'],
        ];

        foreach ($facilities as $facility) {
            Facility::firstOrCreate(['name' => $facility['name']], $facility);
        }

        $roomFacilityIds = Facility::where('scope', 'room')->pluck('id');

        Room::factory(15)->create()->each(function (Room $room) use ($roomFacilityIds) {
            $randomFacilities = $roomFacilityIds->random(rand(2, min(5, $roomFacilityIds->count())));
            $room->facilities()->sync($randomFacilities);
        });
    }
}
