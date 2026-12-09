<?php

namespace App\Http\Controllers;

use App\Models\StaffMember;

class StaffController extends Controller
{
    public function show(StaffMember $staff)
    {
        abort_unless($staff->is_active && $staff->department === 'computing', 404);

        $itemsBySection = $staff->items->groupBy('section');

        return view('pages.faculties.staff-show', compact('staff', 'itemsBySection'));
    }
}