<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\StaffController;
use App\Models\HeroSlide;
use App\Models\News;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InternationalProgrammeController;
use App\Http\Controllers\CourseCategoryController;

use App\Http\Controllers\FaqController;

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

    

    return view('home', compact('heroSlides', 'latestNews', 'testimonials'));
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


// FAQs
    Route::get('/courses/{slug}/faqs', [CourseController::class, 'faqs'])->name('courses.faqs');
    Route::get('/faqs', [FaqController::class, 'index'])->name('faqs');
    

    

    Route::get('/vicechancellor-message', function () {
    $leaders = require resource_path('data/top-management.php');

    return view('pages.about.top-management', compact('leaders'));
})->name('about.top-management');




use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;

// =========================================================
// ADMIN / CMS ROUTES
// =========================================================
Route::prefix('admin')->name('admin.')->group(function () {
    // Public Admin Login Routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Protected Admin Routes (Requires Login + is_admin = true)
    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Hero Banners CRUD
        Route::resource('hero-slides', HeroSlideController::class)->except(['show']);
        
        // News & Events CRUD + Gallery Image Delete
        Route::resource('news', AdminNewsController::class)->except(['show']);
        Route::delete('news/{news}/images/{image}', [AdminNewsController::class, 'destroyImage'])
            ->name('news.images.destroy');
    });
});

