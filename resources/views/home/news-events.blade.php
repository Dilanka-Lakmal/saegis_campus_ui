<div class="news-slider">
    <header class="news-slider__header">
        <h2 class="news-slider__title">Latest News &amp; Events</h2>
        <p class="news-slider__subtitle">
            Find out all the news and events happening at Saegis Campus, from student achievements to upcoming activities.
        </p>
        <div class="mt-2">
            <a href="{{ route('news.index') }}" class="news-readmore fw-bold">
                View All News &amp; Events <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </header>

    <div class="news-slider__viewport" id="newsViewport">
        <div class="news-slider__track" id="newsTrack">

            @forelse($latestNews as $news)
                <article class="news-card">
                    <div class="news-card__thumb">
                        <a href="{{ route('news.show', $news->slug) }}">
                            <img src="{{ asset($news->main_image) }}"
                                 alt="{{ $news->title }}"
                                 loading="lazy" decoding="async"
                                 onerror="this.onerror=null; this.src='{{ asset('images/news/news-placeholder.jpg') }}';">
                        </a>
                    </div>
                    <div class="news-card__body">
                        <p class="news-meta">
                            <span class="news-card__category">{{ $news->category }}</span>
                            <time datetime="{{ $news->published_date->format('Y-m-d') }}">
                                {{ $news->published_date->format('j F Y') }}
                            </time>
                        </p>
                        <h3 class="news-card__title">
                            <a href="{{ route('news.show', $news->slug) }}" class="text-decoration-none text-inherit">
                                {{ $news->title }}
                            </a>
                        </h3>
                        <a href="{{ route('news.show', $news->slug) }}" class="news-readmore">
                            Read more <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            @empty
                <p class="text-center text-muted py-4">No news articles available at the moment.</p>
            @endforelse

        </div>
    </div>

    <!-- Slider controls -->
    <div class="news-slider__controls">
        <button class="news-slider__btn"
                id="newsPrev"
                type="button"
                aria-label="Previous news">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        </button>

        <div class="news-slider__dots" id="newsDots"
             aria-label="Choose news slide"></div>

        <button class="news-slider__btn"
                id="newsNext"
                type="button"
                aria-label="Next news">
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </button>
    </div>
</div>