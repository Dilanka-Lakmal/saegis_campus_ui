@extends('layouts.app')

@section('title', $article->title . ' | Saegis Campus')

@section('content')
<section class="news-article-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb news-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('news.index') }}">News &amp; Events</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($article->title, 45) }}</li>
            </ol>
        </nav>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <span class="news-cat-tag mb-3 d-inline-block">{{ $article->category }}</span>
                <h1 class="article-main-title mb-3">{{ $article->title }}</h1>

                <div class="article-meta-bar d-flex flex-wrap align-items-center gap-3 text-light small">
                    <span><i class="far fa-calendar-alt me-1"></i> {{ $article->published_date->format('F d, Y') }}</span>
                    @if($article->organizer)
                        <span>&bull;</span>
                        <span><i class="fas fa-users me-1"></i> {{ $article->organizer }}</span>
                    @endif
                    @if($article->location)
                        <span>&bull;</span>
                        <span><i class="fas fa-map-marker-alt me-1"></i> {{ $article->location }}</span>
                    @endif
                    <span>&bull;</span>
                    <span><i class="far fa-clock me-1"></i> {{ $article->read_time }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <!-- Main Cover Image -->
                <div class="article-cover-box shadow-sm mb-4">
                    <img
                        src="{{ asset($article->main_image) }}"
                        alt="{{ $article->title }}"
                        class="img-fluid w-100"
                        onerror="this.onerror=null; this.src='{{ asset('images/news/news-placeholder.jpg') }}'"
                    >
                </div>

                <!-- Share & Print Bar -->
                <div class="d-flex flex-wrap justify-content-between align-items-center py-3 px-4 mb-4 rounded-3 bg-light border">
                    <a href="{{ route('news.index') }}" class="text-decoration-none fw-semibold text-navy">
                        <i class="fas fa-arrow-left me-2"></i> Back to All News
                    </a>
                    <div class="d-flex align-items-center gap-2">
                        <span class="small fw-semibold text-muted me-1">Share:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" class="share-circle fb" title="Share on Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->fullUrl()) }}" target="_blank" class="share-circle li" title="Share on LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' - ' . request()->fullUrl()) }}" target="_blank" class="share-circle wa" title="Share on WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <button type="button" onclick="window.print()" class="share-circle pr border-0" title="Print Article">
                            <i class="fas fa-print"></i>
                        </button>
                    </div>
                </div>

                <!-- Long Description Content -->
                <div class="article-body-content mb-5">
                    {!! nl2br(e($article->content)) !!}
                </div>

                <!-- Event Sub-Images Gallery -->
                @if($article->images->count() > 0)
                    <div class="article-gallery-section pt-4 border-top mb-5">
                        <h3 class="h4 fw-bold text-navy mb-1">Event Photo Gallery</h3>
                        <p class="text-muted small mb-4">Click any photo to view full size ({{ $article->images->count() }} photos)</p>

                        <div class="row g-3">
                            @foreach($article->images as $index => $img)
                                <div class="col-lg-3 col-md-4 col-6">
                                    <div
                                        class="gallery-thumb-card shadow-sm"
                                        onclick="openNewsLightbox('{{ asset($img->image_path) }}', '{{ addslashes($img->caption ?? $article->title) }}')"
                                    >
                                        <img
                                            src="{{ asset($img->image_path) }}"
                                            alt="{{ $img->caption ?? $article->title }}"
                                            loading="lazy"
                                        >
                                        <div class="gallery-zoom-overlay">
                                            <i class="fas fa-search-plus"></i>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Related News Section -->
                @if($relatedNews->count() > 0)
                    <div class="pt-5 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="h4 fw-bold text-navy mb-0">Related Stories</h3>
                            <a href="{{ route('news.index') }}" class="news-link-more">View All <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                        <div class="row g-4">
                            @foreach($relatedNews as $rel)
                                <div class="col-md-4">
                                    <article class="news-card h-100 shadow-sm">
                                        <a href="{{ route('news.show', $rel->slug) }}" class="news-card-img-link">
                                            <img src="{{ asset($rel->main_image) }}" alt="{{ $rel->title }}" loading="lazy">
                                            <span class="news-card-category">{{ $rel->category }}</span>
                                        </a>
                                        <div class="news-card-body">
                                            <div class="news-card-meta mb-2">
                                                <span><i class="far fa-calendar-alt me-1"></i> {{ $rel->published_date->format('d M Y') }}</span>
                                            </div>
                                            <h4 class="news-card-title h6 mb-0">
                                                <a href="{{ route('news.show', $rel->slug) }}">{{ $rel->title }}</a>
                                            </h4>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</section>

<!-- Lightbox Modal for Sub-Images -->
<div class="modal fade" id="newsLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark border-0">
            <div class="modal-header border-0 pb-0">
                <p id="lightboxCaption" class="text-white small mb-0"></p>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img id="lightboxImage" src="" alt="Gallery Preview" class="img-fluid rounded" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openNewsLightbox(src, caption) {
    document.getElementById('lightboxImage').src = src;
    document.getElementById('lightboxCaption').textContent = caption;
    new bootstrap.Modal(document.getElementById('newsLightboxModal')).show();
}
</script>
@endpush
@endsection