<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomInventorySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            foreach ([
                ['Standard Double', 'A queen bed and a courtyard view.', 2, 8000, ['101', '102', '103', '104']],
                ['Deluxe Double', 'A king bed and a private balcony overlooking the lake.', 2, 12000, ['201', '202']],
                ['Family Suite', 'Two bedrooms with a shared sitting area.', 4, 18000, ['301', '302']],
            ] as [$name, $description, $capacity, $price, $numbers]) {
                $type = RoomType::firstOrCreate(['name' => $name], [
                    'description' => $description,
                    'capacity' => $capacity,
                    'price_per_night_cents' => $price,
                ]);

                foreach ($numbers as $number) {
                    Room::firstOrCreate(['number' => $number], ['room_type_id' => $type->id]);
                }
            }
        });
    }
}
