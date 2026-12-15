<?php

namespace App\Http\Controllers;

class InternationalProgrammeController extends Controller
{
    public function show(string $partner)
    {
        $partners = require resource_path('data/faculties/international-partners.php');
        abort_unless(isset($partners[$partner]), 404);

        $courses   = require resource_path('data/courses/courses.php');
        $levels    = require resource_path('data/levels.php');
        $summaries = require resource_path('data/faculties/summaries.php');

        // group this partner's courses by level
        $byLevel = [];
        foreach ($partners[$partner]['courses'] as $slug) {
            $level = $courses[$slug]['level'] ?? null;

            if (!isset($courses[$slug]) || !isset($levels[$level])) {
                continue;   // unknown course or a level we don't have a section for
            }

            $byLevel[$level][] = [
                'slug'    => $slug,
                'title'   => $courses[$slug]['title'],
                'summary' => $summaries[$slug] ?? '',
                'image'   => $courses[$slug]['image'] ?? null,
            ];
        }

        // sections follow the order in levels.php; empty levels get no tab
        $sections = [];
        foreach ($levels as $key => $meta) {
            if (!empty($byLevel[$key])) {
                $sections[$key] = ['meta' => $meta, 'courses' => $byLevel[$key]];
            }
        }

        

return view('pages.faculties.international-partner', [
    'partner'  => $partners[$partner],
    'sections' => $sections,
]);
    }
}