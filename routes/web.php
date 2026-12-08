<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FacultyController;
use App\Models\HeroSlide;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
use App\Models\News;
use App\Models\Testimonial;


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

Route::get('/postgraduate-courses', [FacultyController::class, 'graduate'])->name('faculty.graduate');
Route::get('/international-studies', [FacultyController::class, 'international'])->name('faculty.international');

// Department pages
Route::get('/department-of-management', [DepartmentController::class, 'management'])->name('department.management');
Route::get('/department-of-languages', [DepartmentController::class, 'languages'])->name('department.languages');
Route::get('/department-of-computing', [DepartmentController::class, 'computing'])->name('department.computing');

// Course details
Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');

//news
Route::get('/news-events', [NewsController::class, 'index'])->name('news.index');
Route::get('/news-events/{slug}', [NewsController::class, 'show'])->name('news.show');


