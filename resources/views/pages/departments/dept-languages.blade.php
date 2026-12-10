@extends('layouts.app')

@section('title', 'Department of Languages - Saegis Campus')

@section('content')
<!-- BREADCRUMBS BANNER -->
<section class="inner_banner_bread_crumbs margin_bottom_30" style="background: url('/images/inner_pages_banner/news_and_events.jpg');">
    <div class="container-fluid container-xl">
        <div class="row">
            <div class="col-lg-12">
                <div class="bread_crumbs_padding_inner_txt">
                    <h1 class="font_white bullet_title">Department of Languages</h1>
                    <h3 class="font_light_blue bullet_title">The right place for your higher education!</h3>
                </div>
                <div class="d-flex align-items-center bc_max_width">
                    <div class="d-flex me-4 align-items-center">
                        <a href="/" class="font_white">Home</a>
                    </div>
                    <div class="d-flex me-4 align-items-center">
                        <a href="{{ route('faculty.management') }}" class="font_white">Faculty of Management</a>
                    </div>
                    <div class="d-flex me-4 align-items-center">
                        <span class="font_white">Department of Languages</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STICKY SUB-PAGE NAVIGATOR (MATCHING MANAGEMENT DEPT) -->
<nav class="dept-sticky-nav">
    <div class="container-fluid container-xl">
        <div class="dept-nav-wrapper">
            <div class="dept-nav-links">
                <a href="#overview" class="dept-nav-item active">Overview</a>
                <a href="#undergraduate" class="dept-nav-item">Undergraduate</a>
                <a href="#certifications" class="dept-nav-item">Certifications</a>
                <a href="#diplomas" class="dept-nav-item">Diplomas</a>
            </div>
            <div class="dept-nav-cta">
                <a href="#" class="dept-btn-enquire" data-bs-toggle="modal" data-bs-target="#registerModal">
                    <i class="far fa-comment-dots me-1"></i> Enquire
                </a>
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
                    The Department of Languages at Saegis Campus is dedicated to empowering students through comprehensive linguistic, literature, and communication training. Our programs foster advanced communication skills, analytical thinking, and global cultural awareness, preparing graduates for key roles in international relations, education, corporate communications, and digital media.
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
                <p class="text-muted fs-15 mt-2 mb-0">Degree programmes designed to build expert linguistic and communication competencies.</p>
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

        <!-- SUBSECTION 2: CERTIFICATIONS -->
        <div id="certifications" class="dept-course-category-block margin_bottom_90">
            <div class="category-title-header margin_bottom_40">
                <h2 class="category-heading">
                    <i class="fas fa-certificate me-2 font_light_blue"></i>
                    Certifications &amp; <span class="font_light_blue">Dual Programmes</span>
                </h2>
                <p class="text-muted fs-15 mt-2 mb-0">Multi-disciplinary certification programmes blending language proficiency with technical skills.</p>
            </div>

            <div class="row g-4">
                @forelse($certificationCourses as $course)
                    @include('pages.departments.partials.course-card', ['course' => $course])
                @empty
                    <div class="col-12">
                        <p class="text-muted">No certification programmes available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- SUBSECTION 3: DIPLOMAS -->
        <div id="diplomas" class="dept-course-category-block">
            <div class="category-title-header margin_bottom_40">
                <h2 class="category-heading">
                    <i class="fas fa-award me-2 font_light_blue"></i>
                    Diplomas &amp; <span class="font_light_blue">Specialized Courses</span>
                </h2>
                <p class="text-muted fs-15 mt-2 mb-0">Globally recognized qualifications validating proficiency across language domains.</p>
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