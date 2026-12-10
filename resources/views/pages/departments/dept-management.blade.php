@extends('layouts.app')

@section('title', 'Department of Management - Saegis Campus')

@section('content')
<!-- BREADCRUMBS BANNER -->
<section class="inner_banner_bread_crumbs margin_bottom_30" style="background: url('/images/inner_pages_banner/news_and_events.jpg');">
    <div class="container-fluid container-xl">
        <div class="row">
            <div class="col-lg-12">
                <div class="bread_crumbs_padding_inner_txt">
                    <h1 class="font_white bullet_title">Department of Management</h1>
                    <h3 class="font_light_blue bullet_title">The right place for your higher education!</h3>
                </div>
                <div class="d-flex align-items-center bc_max_width">
                    <div class="d-flex me-4 align-items-center">
                        <a href="/" class="font_white">Home</a>
                    </div>
                    <div class="d-flex me-4 align-items-center">
                        <a href="/faculty-of-management" class="font_white">Faculty of Management</a>
                    </div>
                    <div class="d-flex me-4 align-items-center">
                        <span class="font_white">Department of Management</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STICKY SUB-PAGE NAVIGATOR -->
<nav class="dept-sticky-nav">
    <div class="container-fluid container-xl">
        <div class="dept-nav-wrapper">
            <div class="dept-nav-links">
                <a href="#overview" class="dept-nav-item active">Overview</a>
                <a href="#undergraduate" class="dept-nav-item">Undergraduate</a>
                <a href="#top-up" class="dept-nav-item">Top-Up Degrees</a>
                <a href="#hnd" class="dept-nav-item">HND Programmes</a>
                <a href="#diplomas" class="dept-nav-item">Diplomas</a>
            </div>
            <div class="dept-nav-cta">
                <a href="#" class="dept-btn-apply" data-bs-toggle="modal" data-bs-target="#registerModal">
                    Apply Now <i class="fas fa-chevron-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- OVERVIEW SECTION -->
<section id="overview" class="dept-section-spacing bg-white">
    <div class="container-fluid container-xl">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="dept-dual-title margin_bottom_15">
                    Department <span class="font_light_blue">Overview</span>
                </h2>
                <p class="font_dark_gray fs-16 leading-relaxed mb-0">
                    The Department of Management at Saegis Campus is dedicated to developing future-ready corporate leaders, entrepreneurs, and management professionals. Through industry-focused curricula, world-class academic partnerships, and practical learning frameworks, our students gain the strategic vision and practical acumen required to excel in today's dynamic global marketplace.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- AVAILABLE COURSES SECTION -->
<section class="dept-courses-section dept-section-spacing bg-light">
    <div class="container-fluid container-xl">
        
        <!-- Main Section Title -->
        <div class="dept-courses-main-header margin_bottom_68">
            <h1 class="dept-main-title display-6">
                Available <span class="font_light_blue">Courses</span>
            </h1>
        </div>

        <!-- SUBSECTION 1: UNDERGRADUATE DEGREES -->
        <div id="undergraduate" class="dept-course-category-block margin_bottom_90">
            <div class="category-title-header margin_bottom_40">
                <h2 class="category-heading">
                    <i class="fas fa-graduation-cap me-2 font_light_blue"></i>
                    Undergraduate <span class="font_light_blue">Degrees</span>
                </h2>
                <p class="text-muted fs-15 mt-2 mb-0">Four-year UGC-recognized honours degree programmes designed for future leaders.</p>
            </div>

            <div class="row g-4">
                @forelse($undergraduateCourses as $course)
                    @include('pages.departments.partials.course-card', ['course' => $course])
                @empty
                    <div class="col-12">
                        <p class="text-muted">No undergraduate degrees available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- SUBSECTION 2: TOP-UP DEGREES -->
        <div id="top-up" class="dept-course-category-block margin_bottom_90">
            <div class="category-title-header margin_bottom_40">
                <h2 class="category-heading">
                    <i class="fas fa-globe-americas me-2 font_light_blue"></i>
                    Top-Up <span class="font_light_blue">Degrees</span>
                </h2>
                <p class="text-muted fs-15 mt-2 mb-0">Offered in exclusive partnership with Canterbury Christ Church University (UK).</p>
            </div>

            <div class="row g-4">
                @forelse($topUpCourses as $course)
                    @include('pages.departments.partials.course-card', ['course' => $course])
                @empty
                    <div class="col-12">
                        <p class="text-muted">No top-up degrees available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- SUBSECTION 3: HIGHER NATIONAL DIPLOMAS -->
        <div id="hnd" class="dept-course-category-block margin_bottom_90">
            <div class="category-title-header margin_bottom_40">
                <h2 class="category-heading">
                    <i class="fas fa-layer-group me-2 font_light_blue"></i>
                    Higher National <span class="font_light_blue">Diplomas (HND)</span>
                </h2>
                <p class="text-muted fs-15 mt-2 mb-0">Pearson UK qualifications providing direct access to UK top-up degrees.</p>
            </div>

            <div class="row g-4">
                @forelse($hndCourses as $course)
                    @include('pages.departments.partials.course-card', ['course' => $course])
                @empty
                    <div class="col-12">
                        <p class="text-muted">No HND programmes available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- SUBSECTION 4: DIPLOMAS -->
        <div id="diplomas" class="dept-course-category-block">
            <div class="category-title-header margin_bottom_40">
                <h2 class="category-heading">
                    <i class="fas fa-award me-2 font_light_blue"></i>
                    Diplomas &amp; <span class="font_light_blue">Professional Certifications</span>
                </h2>
                <p class="text-muted fs-15 mt-2 mb-0">Specialized certifications tailored for immediate corporate deployment.</p>
            </div>

            <div class="row g-4">
                @forelse($diplomaCourses as $course)
                    @include('pages.departments.partials.course-card', ['course' => $course])
                @empty
                    <div class="col-12">
                        <p class="text-muted">No diploma courses available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</section>
@endsection