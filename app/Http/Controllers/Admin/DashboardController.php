<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\HeroSlide;
use App\Models\News;
use App\Models\StaffMember;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'faculties'    => Faculty::count(),
            'departments'  => Department::count(),
            'categories'   => CourseCategory::count(),
            'courses'      => Course::count(),
            'staff'        => StaffMember::count(),
            'news'         => News::count(),
            'hero_slides'  => HeroSlide::count(),
            'testimonials' => Testimonial::count(),
        ];

        $recentCourses = Course::with(['department', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $recentNews = News::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentCourses', 'recentNews'));
    }
}