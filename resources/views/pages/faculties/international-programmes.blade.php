@extends('layouts.app')

@section('title', 'International Programmes')

@section('content')
<section class="faculty-page">
  <section class="management-section" id="partners">
    <div class="management-container">

      <div class="section-heading">
        <span class="section-label">STUDY WITH OUR PARTNERS</span>
        <h2>International Programmes</h2>
        <p>Choose an awarding partner to see its programmes.</p>
      </div>

      <div class="department-grid">
        @foreach ($cards as $card)
          <article class="department-card">
            <div class="department-image">
              <img src="{{ asset($card['image'] ?? 'images/news/news-placeholder.jpg') }}"
                   alt="{{ $card['title'] }}" loading="lazy">
            </div>
            <div class="department-body">
              <h3>{{ $card['title'] }}</h3>
              <p>{{ $card['card_text'] }}</p>
              <a class="text-link" href="{{ route('international.partner', $card['slug']) }}">
                View Programmes <span>↗</span>
              </a>
            </div>
          </article>
        @endforeach
      </div>

    </div>
  </section>
</section>
@endsection