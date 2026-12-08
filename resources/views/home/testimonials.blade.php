<!-- testimonial -->
<section class="ts-section">
  <p class="ts-eyebrow">What they say</p>
  <h2 class="ts-heading">Real <span>graduate stories</span></h2>
  <div class="ts-divider"></div>

  <div class="ts-stage" id="tsStage">
    @foreach($testimonials as $t)
      <div class="ts-slide {{ $loop->first ? 'active' : '' }}">
        <p class="ts-quote-text">{{ $t->quote }}</p>
        <div class="ts-avatar"><img src="{{ asset($t->photo) }}" alt="{{ $t->name }}"></div>
        <p class="ts-person-name">{{ $t->name }}</p>
        <p class="ts-person-title">{{ $t->designation }}</p>
      </div>
    @endforeach
  </div>

  <div class="ts-controls">
    <button class="ts-nav-btn" id="tsPrevBtn" aria-label="Previous story"><i class="fas fa-chevron-left"></i></button>
    <div class="ts-dots" id="tsDots"></div>
    <button class="ts-nav-btn" id="tsNextBtn" aria-label="Next story"><i class="fas fa-chevron-right"></i></button>
  </div>
</section>