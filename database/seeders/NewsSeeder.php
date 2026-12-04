<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\NewsImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            // News 1 (Existing)
            [
                'title' => 'Tourism Club of Saegis Campus Marks Its 03rd Inauguration',
                'category' => 'Clubs & Societies',
                'excerpt' => 'The Tourism Club of Saegis Campus held its Third Inauguration, appointing new office bearers and launching a year of industry visits and hospitality workshops.',
                'content' => "The Tourism Club of Saegis Campus held its Third Inauguration at Saegis Campus. The event marked the start of a new chapter for the club, with a focus on learning, creativity, exploration, and professional growth in tourism and hospitality.\n\nThe newly appointed office bearers will guide the club and lead its activities throughout the year.",
                'main_image' => 'images\news\news-placeholder.jpg',
                'published_date' => '2026-10-04',
                'location' => 'Saegis Campus Auditorium',
                'organizer' => 'Tourism Club of Saegis Campus',
                'is_featured' => true,
                'sub_images' => [
                    'images\news\bsc-(hons)-software-engineering-1756413041.jpg',
                    'images\news\bsc-(hons)-information-technology-1756413080.jpg',
                    'images\news\bachelor-of-business-management-honours-in-tourism-and-hospitality-management-1756412136.jpg',
                ],
            ],

            // News 2 (New)
            [
                'title' => 'Annual Computing & Innovation Symposium 2026',
                'category' => 'Academic & Research',
                'excerpt' => 'Students and industry leaders gathered to showcase final-year software projects, AI research, and cloud solutions.',
                'content' => "The Faculty of Computing hosted its Annual Computing & Innovation Symposium 2026, bringing together software engineers, tech entrepreneurs, and undergraduate researchers.\n\nStudents presented live demonstrations covering artificial intelligence, cybersecurity, and full-stack enterprise systems.",
                'main_image' => 'images\news\images (2).jpeg',
                'published_date' => '2026-11-12',
                'location' => '8th Floor Auditorium, Saegis Campus',
                'organizer' => 'Faculty of Computing',
                'is_featured' => false,
                'sub_images' => [
                    'images\news\bsc-(hons)-software-engineering-1756413041.jpg',
                    'images\news\bsc-(hons)-information-technology-1756413080.jpg',
                ],
            ],

            // News 3 (New)
            [
                'title' => 'Saegis Inter-Faculty Sports Fiesta & Colours Night',
                'category' => 'Sports & Achievements',
                'excerpt' => 'Over 400 student athletes competed across cricket, badminton, athletics, and basketball during the annual sports festival.',
                'content' => "The Sports Council of Saegis Campus successfully concluded the Inter-Faculty Sports Fiesta, celebrating teamwork, discipline, and athletic excellence.\n\nOutstanding performers were awarded campus colours during the evening ceremony.",
                'main_image' => 'images\news\images (2).jpeg',
                'published_date' => '2026-11-20',
                'location' => 'Campus Grounds & Indoor Complex',
                'organizer' => 'Saegis Sports Council',
                'is_featured' => false,
                'sub_images' => [
                    'images\news\bsc-(hons)-software-engineering-1756413041.jpg',
                    'images\news\bsc-(hons)-information-technology-1756413080.jpg',
                    'images\news\bachelor-of-business-management-honours-in-tourism-and-hospitality-management-1756412136.jpg',
                    'images\news\bachelor-of-business-management-honours-in-marketing-1756411431.jpg',
                ],
            ],

            // News 4 (New)
            [
                'title' => 'International University Pathway & Industry Career Fair',
                'category' => 'Global Partnerships',
                'excerpt' => 'Leading corporate recruiters and international academic partners connected directly with graduating students for internships and global transfers.',
                'content' => "Saegis Campus hosted its Career & Global Pathway Fair, welcoming over 35 top Sri Lankan corporates and international university representatives.\n\nFinal-year undergraduates participated in on-site interviews, CV clinics, and postgraduate counseling sessions.",
                'main_image' => 'images\news\images (2).jpeg',
                'published_date' => '2026-11-28',
                'location' => 'Main Atrium, Saegis Campus',
                'organizer' => 'Career Guidance Unit',
                'is_featured' => false,
                'sub_images' => [
                    'images/news/career-fair/sub1.jpg',
                    'images/news/career-fair/sub2.jpg',
                ],
            ],
        ];

        foreach ($articles as $data) {
            $subImages = $data['sub_images'] ?? [];
            unset($data['sub_images']);

            $news = News::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                array_merge($data, [
                    'slug' => Str::slug($data['title']),
                    'is_published' => true,
                ])
            );

            // Clear old sub-images if re-running seeder so duplicates are avoided
            $news->images()->delete();

            foreach ($subImages as $index => $path) {
                NewsImage::create([
                    'news_id' => $news->id,
                    'image_path' => $path,
                    'caption' => $news->title . ' - Photo ' . ($index + 1),
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}