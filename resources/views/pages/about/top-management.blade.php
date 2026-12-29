@extends('layouts.app')

@section('title', 'Top Management')

@section('content')
<section class="inner_banner_bread_crumbs tm-about-banner">
    <div class="tm-banner-inner">
        <div class="banner-text">
            <h1>Top Management</h1>
            <p class="banner-subtitle">The right place for your Higher Education!</p>
            <div class="banner-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>Top Management</span>
            </div>
        </div>
    </div>
</section>

<div class="tm-wrap tm-body">
    <nav class="tm-jump">
        @foreach ($leaders as $leader)
            <a href="#{{ $leader['id'] }}">{{ $leader['role'] }}</a>
        @endforeach
    </nav>

    @foreach ($leaders as $leader)
        <article class="tm-card" id="{{ $leader['id'] }}">
            <div>
                @if ($leader['photo'])
                    <img class="tm-photo" src="{{ asset($leader['photo']) }}" alt="{{ $leader['name'] }}"
     width="440" height="550" loading="lazy" decoding="async">
                @else
                    <div class="tm-photo">Photo</div>
                @endif
                <h2>{{ $leader['name'] }}</h2>
                @if (!empty($leader['qualifications']))
    <p class="tm-qual">{{ $leader['qualifications'] }}</p>
@endif
                <p class="tm-role">{{ $leader['role'] }}</p>
            </div>

            <div>
                @if ($leader['quote'])
                    <blockquote>{{ $leader['quote'] }}</blockquote>
                @endif

                <p>{{ $leader['paragraphs'][0] }}</p>

                @if (count($leader['paragraphs']) > 1)
                    <details>
                        <summary>Read full message</summary>
                        @foreach (array_slice($leader['paragraphs'], 1) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </details>
                @endif
            </div>
        </article>
    @endforeach
</div>
@endsection