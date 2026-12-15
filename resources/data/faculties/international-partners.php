<?php

// Cards on /international-studies and the pages under it.
// 'courses' = course slugs; each course's level comes from courses.php.
return [
    'pearson' => [
        'title'     => 'Pearson Programmes',
        'card_text' => 'Foundation programmes, HNDs and diplomas awarded by Pearson (UK).',
        'overview'  => 'Programmes offered in partnership with Pearson. Replace with the text from the live site.',
        'courses'   => [
            'foundation-business',
            'foundation-diploma-it',
            'hnd-business-management',
            'hnd-accounting-finance',   // not in the old list; remove if the team says it doesn't belong
            'hnd-software-engineering',
            'hnd-network-engineering',
            'hnd-data-analytics',
            'hnd-travel-tourism',
            'hnd-applied-sciences-biotechnology',
            'dmie',
            'specialist-diploma-event-management',
        ],
    ],
    'cccu' => [
        'title'     => 'Canterbury Christ Church University Programmes',
        'card_text' => 'Top-up degrees and postgraduate programmes with Canterbury Christ Church University (UK).',
        'overview'  => 'Programmes offered in partnership with Canterbury Christ Church University (UK). Replace with the text from the live site.',
        'courses'   => [
            'bsc-business-management',
            'bsc-accounting-finance',
            'beng-software-engineering',
            'mba-international',
        ],
    ],

];