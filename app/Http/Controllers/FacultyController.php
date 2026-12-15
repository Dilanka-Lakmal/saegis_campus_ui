<?php

namespace App\Http\Controllers;

use App\Models\StaffMember;

class FacultyController extends Controller
{
    public function management()
{
    $staffMembers = StaffMember::where('department', 'management')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    return view('pages.faculties.management', [
        'pageBanner' => [
            'title' => 'Faculty of Management, Humanities & Social Sciences',
            'subtitle' => "Empowering tomorrow's leaders",
        ],
        'staffMembers' => $staffMembers,
    ]);
}

    public function computing()
{
    $staffMembers = StaffMember::where('department', 'computing')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    return view('pages.faculties.computing', [
        'pageBanner' => [
            'title' => 'Faculty of Computing & Technology',
            'subtitle' => 'Where technology meets creativity, and possibilities are endless',
        ],
        'staffMembers' => $staffMembers,
    ]);
}

    public function graduate()
    {
        $courses = require resource_path('data/courses/courses.php');
        $list    = require resource_path('data/faculties/graduate-studies.php');

        return view('pages.faculties.graduate-studies', [
            'courses'    => $this->cards($list, $courses),
            'pageBanner' => [
                'title'    => 'Faculty of Graduate Studies',
                'subtitle' => 'The right place for your Higher Education!',
            ],
        ]);
    }

    public function international()
{
    $partners = require resource_path('data/faculties/international-partners.php');

    $cards = [];
    foreach ($partners as $slug => $partner) {
        $cards[] = [
            'slug'      => $slug,
            'title'     => $partner['title'],
            'card_text' => $partner['card_text'] ?? '',
            'image'     => $partner['image'] ?? null,
        ];
    }

    return view('pages.faculties.international-programmes', [
        'cards'      => $cards,
        'pageBanner' => [
            'title'    => 'International Programmes',
            'subtitle' => 'The right place for your Higher Education!',
        ],
    ]);
}

    // Turns a list of slugs into card records; unknown slugs are skipped.
    private function cards(array $slugs, array $courses): array
    {
        $summaries = require resource_path('data/faculties/summaries.php');
        $cards = [];

        foreach ($slugs as $slug) {
            if (!isset($courses[$slug])) {
                continue;
            }

            $cards[] = [
                'slug'    => $slug,
                'title'   => $courses[$slug]['title'],
                'summary' => $summaries[$slug] ?? '',
            ];
        }

        return $cards;
    }
}