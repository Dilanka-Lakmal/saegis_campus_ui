<div class="col-xl-3 col-lg-4 col-md-6">
    <div class="common_box shadow-sm flex-column h-100 bg-white rounded-3 p-3 d-flex">
        <div class="card-img-box margin_bottom_18">
            <img
                src="{{ asset($course->image) }}"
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
                href="{{ $course->external_url ?: route('courses.show', $course->slug) }}"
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