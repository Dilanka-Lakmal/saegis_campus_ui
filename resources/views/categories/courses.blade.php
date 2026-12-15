@extends('layouts.app')

@section('title', $category->name . ' - ' . $department->name . ' | Saegis Campus')

@section('content')
<!-- BREADCRUMBS BANNER -->
<section class="inner_banner_bread_crumbs margin_bottom_30" style="background: url('{{ asset(ltrim($department->hero_image, '/')) }}');">
    <div class="container-fluid container-xl">
        <div class="row">
            <div class="col-lg-12">
                <div class="bread_crumbs_padding_inner_txt">
                    <h1 class="font_white bullet_title">{{ $department->name }}</h1>
                    <h3 class="font_light_blue bullet_title">{{ $category->name }}</h3>
                </div>
                <div class="d-flex align-items-center bc_max_width flex-wrap gap-2">
                    <div class="d-flex me-4 align-items-center">
                        <a href="{{ url('/') }}" class="font_white">Home</a>
                    </div>
                    <div class="d-flex me-4 align-items-center">
                        <a href="{{ route('categories.departments', $category->slug) }}" class="font_white">{{ $category->name }}</a>
                    </div>
                    <div class="d-flex me-4 align-items-center">
                        <span class="font_white">{{ $department->name }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- AVAILABLE COURSES SECTION -->
<section class="dept-courses-section dept-section-spacing bg-light">
    <div class="container-fluid container-xl">

        <!-- Main Section Title -->
        <div class="dept-courses-main-header margin_bottom_68 d-flex justify-content-between align-items-end flex-wrap gap-3">
            <div>
                <h1 class="dept-main-title display-6 mb-1">
                    {{ $category->name }} in <span class="font_light_blue">{{ $department->name }}</span>
                </h1>
                <p class="text-muted fs-15 mb-0">{{ $category->description }}</p>
            </div>
            <a href="{{ route('categories.departments', $category->slug) }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> All {{ $category->name }} Departments
            </a>
        </div>

        <!-- FILTERED COURSE CARDS -->
        <div class="dept-course-category-block">
            <div class="row g-4">
                @foreach($courses as $course)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="common_box shadow-sm flex-column h-100 bg-white rounded-3 p-3 d-flex">
                            <div class="card-img-box margin_bottom_18">
                                <img
                                    src="{{ asset(ltrim($course->image, '/')) }}"
                                    class="img-fluid rounded-2 w-100"
                                    alt="{{ $course->title }}"
                                    onerror="this.onerror=null;this.src='{{ asset('images/news/news-placeholder.jpg') }}';"
                                >
                            </div>
                            <h2 class="margin_bottom_12 text_align_left fs-18 fw-bold font_navy_blue">{{ $course->title }}</h2>
                            <div class="card-full-line margin_bottom_15"></div>
                            <p class="margin_bottom_20 text_align_justify title_long fs-14 text-secondary">
                                {{ $course->short_description }}
                            </p>
                            <div class="w-100 text-center btn_dwn mt-auto pt-3">
                                <a
                                    href="{{ $course->external_url ? $course->external_url : url('/courses/' . $course->slug) }}"
                                    @if($course->external_url) target="_blank" rel="noopener noreferrer" @endif
                                    class="btn_a overlay text-decoration-none"
                                >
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

    </div>
</section>
@endsection