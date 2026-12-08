<!-- partners -->
<section class="pa-section">
  <p class="pa-eyebrow">Global recognition</p>
  <h2 class="pa-heading">Our <span>Partners</span> &amp; Affiliations</h2>
  <div class="pa-divider"></div>
  <p class="pa-intro">Globally recognized partnerships that validate the quality of our programmes.</p>

  <div class="pa-marquee">
    <ul class="pa-track" id="paTrack">
      @foreach ($partners as $partner)
        <li class="pa-logo-item"><img src="{{ asset($partner['logo_url']) }}" alt="{{ $partner['name'] }}"></li>
      @endforeach
    </ul>
  </div>
</section>