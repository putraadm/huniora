<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $blok = fake()->randomElement(['A', 'B', 'C']);
        $lantai = fake()->numberBetween(1, 3);
        $nomor = $blok . $lantai . str_pad((string) fake()->unique()->numberBetween(1, 20), 2, '0', STR_PAD_LEFT);

        return [
            'room_type_id' => RoomType::inRandomOrder()->first()?->id ?? RoomType::factory(),
            'number' => $nomor,
            'slug' => Str::slug('kamar-' . $nomor),
            'floor' => $lantai,
            'size_m2' => fake()->randomElement([9.0, 12.0, 15.0, 18.5]),
            'monthly_price' => fake()->randomElement([750000, 1000000, 1350000, 1750000]),
            'deposit_amount' => fake()->randomElement([0, 300000, 500000]),
            'status' => fake()->randomElement(['available', 'available', 'occupied', 'maintenance']),
            'description' => fake()->sentence(10),
            'is_published' => true,
        ];
    }
}
