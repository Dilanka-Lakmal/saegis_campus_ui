<?php

namespace Database\Seeders;

use App\Models\StaffMember;
use Illuminate\Database\Seeder;

class StaffMemberSeeder extends Seeder
{
    public function run(): void
    {
        $staff = [
            ['navoda-kotugoda', 'Mr. Navoda Kotugoda', 'Dean - FOCT', 'MSc (CMB), BSc (CMB)', 'Navoda-Kotugoda.jpg'],
            ['navodi-sithara', 'Ms. Navodi Sithara', 'Lecturer', 'MSc (Reading), BSc (NSBM)', 'Navodi Sithara.jpeg'],
            ['tharushi-pramodhya', 'Ms. Tharushi Pramodhya', 'Lecturer', 'PhD (Reading), BSc (USJ)', 'Tharushi Promodhya.jpeg'],
            ['ashani-gallage', 'Ms. Ashani Gallage', 'Lecturer', 'MSc (CSU), BSc (KLN)', 'ms-ashani-gallage.jpg'],
            ['udaya-perera', 'Mr. Udaya Perera', 'Lecturer', 'BEng (IIC)', 'Udaya Perera.jpeg'],
            ['wasana-manathunga', 'Ms. Wasana Manathunga', 'Lecturer', 'BSc (WUSL)', 'ms-wasana-manathunga.jpg'],
            ['janidu-fernando', 'Mr. Janidu Fernando', 'Assistant Lecturer', 'PhD (Reading) (PDN), BSc (NSBM)', 'mr-janidu-fernando.jpg'],
            ['abilaas-renganathan', 'Mr. Abilaas Renganathan', 'Assistant Lecturer', 'BSc (Herts)', 'Abilaas Reganathan.jpeg'],
            ['vidushani-imanthika', 'Ms. Vidushani Imanthika', 'Assistant Lecturer (Intermediate)', 'MSc (Reading) (USJ), BSc (Saegis Campus)', 'Vidushani Imanthika.jpeg'],
            ['themira-edirisinghe', 'Mr. Themira Edirisinghe', 'Assistant Lecturer (Intermediate)', 'BSc (NSBM)', 'mr-themira-edirisinghe.jpg'],
            ['ajan-sri-sheheran', 'Mr. Ajan Sri Sheheran', 'Assistant Lecturer (Intermediate)', 'BIT (Saegis Campus)', 'Ajan Sheheran.jpeg'],
        ];

        foreach ($staff as $i => [$slug, $name, $role, $qual, $photo]) {
            StaffMember::updateOrCreate(
                ['slug' => $slug],
                [
                    'department'     => 'computing',
                    'name'           => $name,
                    'role'           => $role,
                    'qualifications' => $qual,
                    'photo'          => $photo,
                    'sort_order'     => $i + 1,
                ]
            );
        }
    }
}