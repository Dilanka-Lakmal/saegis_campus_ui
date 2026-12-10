<?php

namespace Database\Seeders;

use App\Models\StaffMember;
use Illuminate\Database\Seeder;

class StaffMemberSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'computing' => [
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
            ],
            'management' => [
                ['yamuna-fernando', 'Ms. Yamuna Fernando', 'Dean - FMHSS', 'PhD (Reading), MBA (USJ), BSc (SUSL)', 'Yamuna Fernando.jpeg'],
                ['iruni-satharasinghe', 'Ms. Iruni Satharasinghe', 'HOD - DOM (Saegis Programmes)', 'MBA (UoM), BSc (USJ)', 'Iruni Satharasinghe.jpg'],
                ['selvananthan-gopikrishna', 'Mr. Selvananthan Gopikrishna', 'Senior Lecturer', 'PhD (Reading), MPhil (USJ), MBA (Wales), BA (Wolverhampton)', 'selvananthan gopikrishna.jpg'],
                ['paramitha-herath', 'Ms. Paramitha Herath', 'Senior Lecturer', 'MSc (CMB), MBA (CCCU), CTHE (USJ), BSc (CCCU)', 'Paramitha Herath.jpeg'],
                ['dinusha-rathnayake', 'Ms. Dinusha Rathnayake', 'Senior Lecturer', 'MIT (KLN), MSc (Northumbria), BSc (Northumbria), BBM (UWU)', 'ms-dinusha-rathnayake.jpg'],
                ['pipuni-dharmathilake', 'Ms. Pipuni Dharmathilake', 'Lecturer', 'MSc (Reading) UoM, BSc (USJ), CTHE (KLN)', 'Pipuni-Dharmathilake.jpg'],
                ['niroshani-sandamali', 'Ms. Niroshani Sandamali', 'Assistant Lecturer', 'MBA (Reading) (PIM), BBM (KLN)', 'Niroshani-Sandamali.jpg'],
                ['nethmini-sandalekha', 'Ms. Nethmini Sandalekha', 'Assistant Lecturer', 'BBA (RUH)', 'Nethmini-Sandalekha.jpg'],
                ['kaumini-hasanga', 'Ms. Kaumini Hasanga', 'Assistant Lecturer', 'BSc (SUSL)', 'Kaumini Hasanga.jpeg'],
                ['nethmi-umaya', 'Ms. Nethmi Umaya', 'Assistant Lecturer', 'BSc (RJT)', 'ms-nethmi-umaya.jpg'],
                ['himashi-muthugala', 'Ms. Himashi Muthugala', 'Assistant Lecturer (Intermediate)', 'MSc (Reading) (CMB), BBA (SLIIT)', 'ms-himashi-muthugala.jpg'],
            ],
        ];

        foreach ($departments as $department => $staff) {
            foreach ($staff as $i => [$slug, $name, $role, $qual, $photo]) {
                StaffMember::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'department'     => $department,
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
}