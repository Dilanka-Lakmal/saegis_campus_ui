<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffMember extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public const SECTIONS = [
    'qualifications' => 'Qualifications',
    'teaching-areas' => 'Teaching Areas',
    'publications'   => 'Publications',
    'research'       => 'Research Interests & Projects',
    'editorial'      => 'Editorial Work',
    'supervision'    => 'Graduate Supervision',
    'awards'         => 'Awards & Grants',
    'memberships'    => 'Memberships, Executive & Other Positions On Boards',
];

public function items()
{
    return $this->hasMany(StaffProfileItem::class)->orderBy('sort_order');
}

public function getPhotoUrlAttribute(): string
{
    $path = "images/faculty/{$this->department}/staff/{$this->photo}";

    return file_exists(public_path($path))
        ? asset($path)
        : asset('images/faculty/staff-placeholder.svg');
}

}
