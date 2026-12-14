@extends('layouts.app')

@section('title', $category->name . ' - Departments | Saegis Campus')

@section('content')
<section class="inner_banner_bread_crumbs margin_bottom_30">
    <div class="container">
        <div class="banner-text">
            <h1>{{ $category->name }}</h1>
            <p class="banner-subtitle">{{ $category->description }}</p>

            <nav class="banner-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>{{ $category->name }}</span>
            </nav>
        </div>
    </div>
</section>

<section class="faculty-page">
    <section class="management-section" id="departments">
        <div class="management-container">

            <div class="section-heading">
                <span class="section-label">DISCOVER YOUR PATH</span>
                <h2>Available Departments</h2>
                <p>Select a department offering {{ $category->name }} at Saegis Campus.</p>
            </div>

            @if($departments->isEmpty())
                <div class="text-center py-5">
                    <p class="text-muted fs-16">No departments currently offer active programmes in this category.</p>
                    <a href="{{ url('/') }}" class="btn btn-primary mt-3">Back to Home</a>
                </div>
            @else
                <div class="department-grid">
                    @foreach($departments as $department)
                        <article class="department-card">
                            <div class="department-image">
                                <img
                                    src="{{ asset(ltrim($department->hero_image, '/')) }}"
                                    alt="{{ $department->name }}"
                                    onerror="this.onerror=null;this.src='{{ asset('images/news/news-placeholder.jpg') }}';"
                                    loading="lazy">
                            </div>

                            <div class="department-body">
                                <span class="badge bg-light text-primary mb-2">
                                    {{ $department->courses_count }} {{ Str::plural('Programme', $department->courses_count) }} Available
                                </span>
                                <h3>{{ $department->name }}</h3>
                                <p>{{ $department->description }}</p>

                                <a class="text-link" href="{{ route('categories.department.courses', [$category->slug, $department->slug]) }}">
                                    View {{ $category->name }} <span>↗</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

        </div>
    </section>
</section>
@endsection