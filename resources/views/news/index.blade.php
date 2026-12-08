@extends('layouts.app')

@section('title', 'News & Events | Saegis Campus')

@section('content')
<section class="news-hero-section">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb news-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">News &amp; Events</li>
            </ol>
        </nav>
        <div class="row align-items-end">
            <div class="col-lg-8">
                <span class="news-kicker">LIFE AT SAEGIS</span>
                <h1 class="news-hero-title">Campus News, Events &amp; Milestones</h1>
                <p class="news-hero-subtitle mb-0">
                    Stay updated with academic conferences, student club initiatives, global partnerships, and campus life at Saegis Campus.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Smart News Finder & Filter Bar -->
<section class="news-finder-wrapper">
    <div class="container">
        <form action="{{ route('news.index') }}" method="GET" id="newsFilterForm" class="news-finder-card shadow-sm">
            <div class="row g-3 align-items-center">
                <!-- Keyword Search -->
                <div class="col-lg-5 col-md-12">
                    <div class="news-search-box">
                        <i class="fas fa-search search-icon"></i>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="Search news by title, club, event, or keyword..."
                        >
                        @if(request('search'))
                            <a href="{{ route('news.index', request()->except('search', 'page')) }}" class="clear-search" title="Clear search">
                                <i class="fas fa-times"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Year Filter -->
                <div class="col-lg-2 col-md-4 col-6">
                    <select name="year" class="form-select news-select" onchange="this.form.submit()">
                        <option value="all">All Years</option>
                        @foreach($years as $yr)
                            <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Sort Order -->
                <div class="col-lg-3 col-md-4 col-6">
                    <select name="sort" class="form-select news-select" onchange="this.form.submit()">
                        <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Sort: Newest First</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Sort: Oldest First</option>
                        <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Sort: Most Viewed</option>
                    </select>
                </div>

                <!-- Submit Button -->
                <div class="col-lg-2 col-md-4 col-12">
                    <button type="submit" class="btn news-search-btn w-100">
                        Find News
                    </button>
                </div>
            </div>

            <!-- Category Filter Pills -->
            <div class="news-category-pills mt-3 pt-3 border-top">
                <button
                    type="submit"
                    name="category"
                    value="all"
                    class="cat-pill {{ request('category', 'all') === 'all' ? 'active' : '' }}"
                >
                    All Stories
                </button>
                @foreach($categories as $cat)
                    <button
                        type="submit"
                        name="category"
                        value="{{ $cat }}"
                        class="cat-pill {{ request('category') === $cat ? 'active' : '' }}"
                    >
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </form>
    </div>
</section>

<section class="news-listing-section py-5">
    <div class="container">

        <!-- Active Filter Status Bar -->
        @if(request('search') || (request('category') && request('category') !== 'all') || (request('year') && request('year') !== 'all'))
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 p-3 rounded-3 bg-light border">
                <div class="small text-muted">
                    Showing <strong>{{ $newsList->total() }}</strong> result(s)
                    @if(request('search')) for <strong>"{{ request('search') }}"</strong> @endif
                    @if(request('category') && request('category') !== 'all') in <strong>{{ request('category') }}</strong> @endif
                    @if(request('year') && request('year') !== 'all') from <strong>{{ request('year') }}</strong> @endif
                </div>
                <a href="{{ route('news.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-undo me-1"></i> Reset All Filters
                </a>
            </div>
        @endif

        <!-- Featured Story Spotlight -->
        @if($featuredNews)
            <article class="featured-news-card shadow-sm mb-5">
                <div class="row g-0 align-items-stretch">
                    <div class="col-lg-7">
                        <div class="featured-img-wrap">
                            <img
                                src="{{ asset($featuredNews->main_image) }}"
                                alt="{{ $featuredNews->title }}"
                                onerror="this.onerror=null; this.src='{{ asset('images/news/news-placeholder.jpg') }}'"
                            >
                            <span class="featured-badge"><i class="fas fa-star me-1"></i> Featured Story</span>
                        </div>
                    </div>
                    <div class="col-lg-5 d-flex flex-column justify-content-between p-4 p-lg-5">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="news-cat-tag">{{ $featuredNews->category }}</span>
                                <span class="text-muted small">
                                    <i class="far fa-calendar-alt me-1"></i> {{ $featuredNews->published_date->format('d M Y') }}
                                </span>
                            </div>
                            <h2 class="featured-title mb-3">
                                <a href="{{ route('news.show', $featuredNews->slug) }}">
                                    {{ $featuredNews->title }}
                                </a>
                            </h2>
                            <p class="featured-excerpt text-muted mb-4">
                                {{ Str::limit($featuredNews->excerpt, 200) }}
                            </p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                            <span class="small text-muted">
                                <i class="far fa-clock me-1"></i> {{ $featuredNews->read_time }}
                            </span>
                            <a href="{{ route('news.show', $featuredNews->slug) }}" class="btn news-read-btn">
                                Read Full Story <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        @endif

        <!-- News Cards Grid -->
        @if($newsList->count() > 0)
            <div class="row g-4">
                @foreach($newsList as $item)
                    <div class="col-xl-4 col-md-6">
                        <article class="news-card h-100 shadow-sm">
                            <a href="{{ route('news.show', $item->slug) }}" class="news-card-img-link">
                                <img
                                    src="{{ asset($item->main_image) }}"
                                    alt="{{ $item->title }}"
                                    loading="lazy"
                                    onerror="this.onerror=null; this.src='{{ asset('images/news/news-placeholder.jpg') }}'"
                                >
                                <span class="news-card-category">{{ $item->category }}</span>
                            </a>

                            <div class="news-card-body d-flex flex-column">
                                <div class="news-card-meta mb-2">
                                    <span><i class="far fa-calendar-alt me-1"></i> {{ $item->published_date->format('d M Y') }}</span>
                                    <span>&bull;</span>
                                    <span><i class="far fa-clock me-1"></i> {{ $item->read_time }}</span>
                                </div>

                                <h3 class="news-card-title mb-2">
                                    <a href="{{ route('news.show', $item->slug) }}">
                                        {{ $item->title }}
                                    </a>
                                </h3>

                                <p class="news-card-excerpt text-muted mb-4">
                                    {{ Str::limit($item->excerpt, 130) }}
                                </p>

                                <div class="news-card-footer mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                                    <span class="small text-muted text-truncate pe-2">
                                        @if($item->organizer)
                                            <i class="fas fa-users me-1 text-primary"></i> {{ $item->organizer }}
                                        @endif
                                    </span>
                                    <a href="{{ route('news.show', $item->slug) }}" class="news-link-more">
                                        Read More <i class="fas fa-chevron-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-5 d-flex justify-content-center">
                {{ $newsList->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="text-center py-5 my-4 bg-light rounded-4 border">
                <i class="far fa-newspaper fa-3x text-muted mb-3"></i>
                <h3 class="h5 fw-bold">No matching news articles found</h3>
                <p class="text-muted mb-3">Try adjusting your search keywords, category, or year filter.</p>
                <a href="{{ route('news.index') }}" class="btn news-search-btn">View All News</a>
            </div>
        @endif

    </div>
</section>
@endsection