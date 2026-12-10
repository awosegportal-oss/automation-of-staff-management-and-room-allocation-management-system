<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\AccommodationCategory;
use App\Models\House;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $category = AccommodationCategory::create([
            'name' => 'Staff Accommodation',
            'description' => 'Default accommodation category for staff housing.',
            'is_active' => true,
        ]);

        // Jebba houses
        $jebbaHouses = [
            'DRIVERS LODGE' => 3,
            'ESCORT LODGE' => 3,
            'SANTO ANTONIO' => 3,
            'CHURCHILL FALL' => 4,
            'KAINJI' => 8,
            'SHIRORO' => 4,
            'RENIASSANCE' => 3,
            'GURARA' => 4,
            'AKOSOMBO' => 3,
            'YUCAN' => 8,
            'KASHIMBILA' => 5,
            'HOOVER' => 5,
            'DADINKOWA' => 6,
        ];

        // Kainji houses
        $kainjiHouses = [
            'Dornier Camp' => 33,
            'Academy' => 40,
            'B6-A5 chairman guest house' => 9,
            'EB/74' => 4,
            'EB/ 67' => 4,
            'EB/35' => 3,
            'B6-A6 Afry guest house' => 7,
            'B-54' => 4,
            'A1-1 8 bedrooms' => 4,
            'EB/93' => 3,
            'B6-A3 Mesl guest house' => 6,
        ];

        foreach ($jebbaHouses as $name => $roomCount) {
            $house = House::create([
                'accommodation_category_id' => $category->id,
                'name' => $name,
                'location' => 'Jebba',
            ]);

            for ($i = 1; $i <= $roomCount; $i++) {
                Room::create([
                    'house_id' => $house->id,
                    'number' => sprintf('Room %d', $i),
                    'capacity' => 1,
                    'status' => 'vacant',
                ]);
            }
        }

        foreach ($kainjiHouses as $name => $roomCount) {
            $house = House::create([
                'accommodation_category_id' => $category->id,
                'name' => $name,
                'location' => 'Kainji',
            ]);

            for ($i = 1; $i <= $roomCount; $i++) {
                Room::create([
                    'house_id' => $house->id,
                    'number' => sprintf('Room %d', $i),
                    'capacity' => 1,
                    'status' => 'vacant',
                ]);
            }
        }

        // Super Admin
        User::create([
            'name' => 'Super Admin',
            'staff_id' => 'AD001',
            'email' => 'admin@sams.test',
            'department' => 'Admin',
            'grade_level' => 'GL 16',
            'phone_number' => '08000000000',
            'gender' => 'Male',
            'location' => 'Jebba',
            'role' => UserRole::SuperAdmin,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Demo Staff
        User::create([
            'name' => 'John Doe',
            'staff_id' => 'ST001',
            'email' => 'staff@sams.test',
            'department' => 'Admin',
            'grade_level' => 'GL 08',
            'phone_number' => '08011111111',
            'gender' => 'Male',
            'location' => 'Jebba',
            'role' => UserRole::Staff,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
    }
}
