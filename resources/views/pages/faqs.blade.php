@extends('layouts.app')

@section('title', 'FAQs')

@section('content')
@include('partials.inner-banner', [
    'pageBanner' => [
        'title' => 'Frequently Asked Questions',
        'subtitle' => 'Find answers to common questions',
    ],
])

<section class="faq-body">
    <div class="faq-chips">
        <button class="faq-chip active" data-filter="all">All</button>
        @foreach ($faqs as $category => $items)
            <button class="faq-chip" data-filter="{{ Str::slug($category) }}">{{ $category }}</button>
        @endforeach
    </div>

    @foreach ($faqs as $category => $items)
        <div class="faq-group" data-group="{{ Str::slug($category) }}">
            <h2>{{ $category }}</h2>
            @foreach ($items as $item)
                <details>
                    <summary>{{ $item['q'] }}</summary>
                    <p>{{ $item['a'] }}</p>
                </details>
            @endforeach
        </div>
    @endforeach
</section>

@vite(['resources/css/components/faqs.css', 'resources/js/faqs.js'])
@endsection