@extends('layouts.app')

@section('title', $partner['title'] . ' - Saegis Campus')

@section('content')
<!-- BREADCRUMBS BANNER -->
<section class="inner_banner_bread_crumbs margin_bottom_30" style="background: url('/images/inner_pages_banner/news_and_events.jpg');">
    <div class="container-fluid container-xl">
        <div class="row">
            <div class="col-lg-12">
                <div class="bread_crumbs_padding_inner_txt">
                    <h1 class="font_white bullet_title">{{ $partner['title'] }}</h1>
                    <h3 class="font_light_blue bullet_title">The right place for your higher education!</h3>
                </div>
                <div class="d-flex align-items-center bc_max_width">
                    <div class="d-flex me-4 align-items-center">
                        <a href="/" class="font_white">Home</a>
                    </div>
                    <div class="d-flex me-4 align-items-center">
                        <a href="{{ route('faculty.international') }}" class="font_white">International Programmes</a>
                    </div>
                    <div class="d-flex me-4 align-items-center">
                        <span class="font_white">{{ $partner['title'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STICKY SUB-PAGE NAVIGATOR (tabs come from the data) -->
<nav class="dept-sticky-nav">
    <div class="container-fluid container-xl">
        <div class="dept-nav-wrapper">
            <div class="dept-nav-links">
                <a href="#overview" class="dept-nav-item active">Overview</a>
                @foreach ($sections as $key => $section)
                    <a href="#{{ $key }}" class="dept-nav-item">{{ $section['meta']['tab'] }}</a>
                @endforeach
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
                    Programme <span class="font_light_blue">Overview</span>
                </h2>
                <p class="font_dark_gray fs-16 leading-relaxed mb-0">{{ $partner['overview'] }}</p>
            </div>
        </div>
    </div>
</section>

<!-- AVAILABLE COURSES SECTION -->
<section class="dept-courses-section dept-section-spacing bg-light">
    <div class="container-fluid container-xl">

        <div class="dept-courses-main-header margin_bottom_68">
            <h1 class="dept-main-title display-6">
                Available <span class="font_light_blue">Courses</span>
            </h1>
        </div>

        @foreach ($sections as $key => $section)
            <div id="{{ $key }}" class="dept-course-category-block {{ $loop->last ? '' : 'margin_bottom_90' }}">
                <div class="category-title-header margin_bottom_40">
                    <h2 class="category-heading">
                        <i class="fas {{ $section['meta']['icon'] }} me-2 font_light_blue"></i>
                        {{ $section['meta']['heading'][0] }} <span class="font_light_blue">{{ $section['meta']['heading'][1] }}</span>
                    </h2>
                    <p class="text-muted fs-15 mt-2 mb-0">{{ $section['meta']['subtitle'] }}</p>
                </div>

                <div class="row g-4">
                    @foreach ($section['courses'] as $course)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="common_box shadow-sm flex-column h-100 bg-white rounded-3 p-3 d-flex">
                                @if ($course['image'])
                                    <div class="card-img-box margin_bottom_18">
                                        <img src="{{ asset('images/programs/' . $course['image']) }}" class="img-fluid rounded-2 w-100" alt="{{ $course['title'] }}">
                                    </div>
                                @endif
                                <h2 class="margin_bottom_12 text_align_left fs-18 fw-bold font_navy_blue">{{ $course['title'] }}</h2>
                                <div class="card-full-line margin_bottom_15"></div>
                                <p class="margin_bottom_20 text_align_justify title_long fs-14 text-secondary">{{ $course['summary'] }}</p>
                                <div class="w-100 text-center btn_dwn mt-auto pt-3">
                                    <a href="{{ route('courses.show', $course['slug']) }}" class="btn_a overlay text-decoration-none">
                                        <div class="d-flex align-items-center site_btn_navy overlay text_uppercase">
                                            <div class="inline_block me-2"><div class="btn_circle_white">+</div></div>
                                            <div class="inline_block"><p class="font_white mb-0 fw-bold fs-12">Read More</p></div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

    </div>
</section>
@endsection