@extends('layouts.app')

@section('title', 'FAQs - ' . $course['title'])

@section('content')
    <section class="course-faq">
        <div class="container">
            <h2>Frequently asked questions</h2>

            @forelse ($faqs as $faq)
                <details class="course-faq-item" name="course-faq" @if ($loop->first) open @endif>
                    <summary>{{ $faq['question'] }}</summary>
                    <p>{{ $faq['answer'] }}</p>
                </details>
            @empty
                <p>No questions have been added for this course yet.</p>
            @endforelse

            <a href="{{ route('courses.show', $slug) }}" class="course-faq-btn">Back to course</a>
        </div>
    </section>
@endsection