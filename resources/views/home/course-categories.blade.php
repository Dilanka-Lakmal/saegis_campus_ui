@php
  // Fetch categories directly from the database (only categories with active courses)
  $courseCategories = \App\Models\CourseCategory::whereHas('courses', function ($q) {
      $q->where('is_active', true);
  })->orderBy('order')->get();

  $categoryImages = [
    'certifications' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=400&h=280&fit=crop',
    'foundation'     => 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?w=400&h=280&fit=crop',
    'diplomas'       => 'https://images.unsplash.com/photo-1543269865-cbf427effbad?w=400&h=280&fit=crop',
    'hnd'            => 'https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?w=400&h=280&fit=crop',
    'top-up'         => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=400&h=280&fit=crop',
    'undergraduate'  => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=400&h=280&fit=crop',
  ];

  $categorySchedules = [
    'certifications' => 'Weekdays',
    'foundation'     => 'Weekdays / Weekends',
    'diplomas'       => 'Weekdays / Weekends',
    'hnd'            => 'Weekdays / Weekends',
    'top-up'         => 'Weekends (Sundays)',
    'undergraduate'  => 'Weekdays / Weekends',
  ];
@endphp

<section class="course-categories">

  <div class="course-heading">
    <span class="heading-small">Explore</span>
    <h2>Our <span>Course Categories</span></h2>
    <p>Discover a wide range of programmes designed to help you achieve your academic and career goals.</p>
  </div>

  <div class="level-slider">
    <div class="level-track" id="levelTrack">

      @foreach($courseCategories as $cat)
        <div class="card">
          <img src="{{ $categoryImages[$cat->slug] ?? 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=400&h=280&fit=crop' }}" alt="{{ $cat->name }}">
          <div class="card-body">
            <p class="card-title">{{ $cat->name }}</p>
            <ul class="facts">
              <li><i class="fas fa-clock"></i>{{ $categorySchedules[$cat->slug] ?? 'Weekdays / Weekends' }}</li>
              <li class="intake"><i class="fas fa-calendar-check"></i>Next intake: September 2026</li>
            </ul>
            <div class="card-actions">
              <a href="#"
                 class="btn btn-outline enquire-category-btn"
                 data-bs-toggle="modal"
                 data-bs-target="#registerModal"
                 data-category="{{ $cat->name }}">
                 Enquire
              </a>
              <a href="{{ route('categories.departments', $cat->slug) }}" class="btn btn-solid">
                View details
              </a>
            </div>
          </div>
        </div>
      @endforeach

    </div>
  </div>
</section>

<script>
  // Pre-fill modal course field when clicking Enquire (works for cloned slider cards too)
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.enquire-category-btn');
    if (btn) {
      var courseInput = document.getElementById('inqcourse');
      if (courseInput) {
        courseInput.value = btn.getAttribute('data-category');
      }
    }
  });

  // Infinite slider loop (your existing script)
  (function () {
    var track = document.getElementById('levelTrack');
    if (!track) return;

    var DELAY = 2500; // time between slides (ms)

    var originals = Array.prototype.slice.call(track.querySelectorAll('.card'));
    if (originals.length < 2) return;

    originals.forEach(function (card) {
      var clone = card.cloneNode(true);
      clone.setAttribute('aria-hidden', 'true');
      track.appendChild(clone);
    });

    track.style.scrollSnapType = 'none';

    var cards = track.querySelectorAll('.card');
    var step = cards[1].offsetLeft - cards[0].offsetLeft;
    var loopWidth = cards[originals.length].offsetLeft - cards[0].offsetLeft;

    function goNext() {
      if (track.scrollLeft >= loopWidth - 2) {
        track.scrollTo({ left: track.scrollLeft - loopWidth, behavior: 'instant' });
      }
      track.scrollBy({ left: step, behavior: 'smooth' });
    }

    var timer = setInterval(goNext, DELAY);

    track.addEventListener('mouseenter', function () { clearInterval(timer); });
    track.addEventListener('mouseleave', function () { timer = setInterval(goNext, DELAY); });
  })();
</script>