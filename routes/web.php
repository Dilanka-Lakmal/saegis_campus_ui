<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\StaffController;
use App\Models\HeroSlide;
use App\Models\News;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InternationalProgrammeController;
use App\Http\Controllers\CourseCategoryController;


// Homepage
Route::get('/', function () {
    $heroSlides = HeroSlide::where('is_active', true)
        ->orderBy('id', 'asc')
        ->get();

    $latestNews = News::where('is_published', true)
        ->orderBy('published_date', 'desc')
        ->orderBy('id', 'desc')
        ->take(6)
        ->get();

    $testimonials = Testimonial::where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    try {
        $partners = Cache::remember('partners', 600, function () {
            return Http::timeout(5)
                ->withHeaders(['apikey' => config('services.supabase.key')])
                ->get(config('services.supabase.url') . '/rest/v1/partners', [
                    'select'    => '*',
                    'is_active' => 'eq.true',
                    'order'     => 'sort_order.asc',
                ])
                ->throw()
                ->json();
        });
    } catch (\Throwable $e) {
        report($e);
        $partners = [];
    }

    return view('home', compact('heroSlides', 'latestNews', 'testimonials', 'partners'));
})->name('home');

// Faculty pages
Route::get('/faculty-of-management', [FacultyController::class, 'management'])->name('faculty.management');
Route::get('/faculty-of-computing', [FacultyController::class, 'computing'])->name('faculty.computing');

// Route::get('/faculty/computing/staff/{staff:slug}', [StaffController::class, 'show'])->name('staff.show');
Route::get('/faculty/{department}/staff/{staff:slug}', [StaffController::class, 'show'])
    ->whereIn('department', ['computing', 'management'])
    ->name('staff.show');

Route::get('/postgraduate-courses', [FacultyController::class, 'graduate'])->name('faculty.graduate');
Route::get('/international-studies', [FacultyController::class, 'international'])->name('faculty.international');

Route::get('/international-studies/{partner}', [InternationalProgrammeController::class, 'show'])
    ->where('partner', '[a-z0-9-]+')
    ->name('international.partner');

// Department pages
Route::get('/department-of-management', [DepartmentController::class, 'management'])->name('department.management');
Route::get('/department-of-languages', [DepartmentController::class, 'languages'])->name('department.languages');
Route::get('/department-of-computing', [DepartmentController::class, 'computing'])->name('department.computing');

// Course details
Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');

// News
Route::get('/news-events', [NewsController::class, 'index'])->name('news.index');
Route::get('/news-events/{slug}', [NewsController::class, 'show'])->name('news.show');

// 1. Click "View details" on a Category Card -> Shows Departments offering that Category
Route::get('/course-categories/{category}', [CourseCategoryController::class, 'departments'])
    ->name('categories.departments');

// 2. Click a Department Card -> Shows ONLY that Category's Courses in that Department
Route::get('/course-categories/{category}/{department}', [CourseCategoryController::class, 'courses'])
    ->name('categories.department.courses');