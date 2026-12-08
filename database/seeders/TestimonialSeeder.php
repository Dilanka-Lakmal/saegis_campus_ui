<?php

namespace Database\Seeders;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;


class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Darshana Caldera',
                'designation' => 'Accountant',
                'quote' => 'Taking on the MBA International programme at Saegis Campus was one of the most challenging yet rewarding decisions I\'ve made. It transformed how I approach problems and make decisions today.',
                'photo' => 'images/testimonial/darshana-kaldera.jpg',
                'sort_order' => 1,
            ],
            [
                'name' => 'Sajitha Mahanama',
                'designation' => 'Maritime Professional',
                'quote' => 'After a decade in Strategic Maritime Human Capital Management, the Saegis / CCCU MBA let me earn my qualification without a long career hiatus — hands-on, and immediately relevant.',
                'photo' => 'images/testimonial/sajith-mahanama.jpg',
                'sort_order' => 2,
            ],
            [
                'name' => 'Tharaka Rathnaweera',
                'designation' => 'Director, Revenue Operations',
                'quote' => 'Completing my MBA (International) at Saegis, affiliated with Canterbury Christ Church University, UK, gave me a strong global business perspective and a well-rounded education.',
                'photo' => 'images/testimonial/tharaka.jpg',
                'sort_order' => 3,
            ],
            [
                'name' => 'Chamoth Dhasan Liyanage',
                'designation' => 'Entry-Level PhD Student, MBA, BEng (Hons)',
                'quote' => 'As an engineer, my goal was to gain managerial skills. The program\'s focus on problem-solving and self-branding was invaluable — I now serve as Director for three companies.',
                'photo' => 'images/testimonial/chamoth.png',
                'sort_order' => 4,
            ],
        ];

        foreach ($items as $item) {
            Testimonial::updateOrCreate(
                ['name' => $item['name']],
                $item + ['is_active' => true]
            );
        }
    }
}
