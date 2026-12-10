@extends('layouts.app')

@section('title', 'Faculty of Management, Humanities & Social Sciences')

@section('content')
    <section class="faculty-page">


<!-- Departments Section -->
<section class="management-section" id="departments">
  <div class="management-container">

    <div class="section-heading">
      <span class="section-label">DISCOVER YOUR PATH</span>
      <h2>Our Departments</h2>
      <p>Explore the academic areas within our faculty.</p>
    </div>

    <div class="department-grid">

      <!-- Department of Management -->
      <article class="department-card">
        <div class="department-image">
          <img
            src="images/faculty/management/hero/department-of-management.jpg"
            alt="Department of Management"
            loading="lazy">
        </div>

        <div class="department-body">
          
          <h3>Department of Management</h3>
          <p>
            Explore management education, business knowledge,
            leadership, and professional development.
          </p>
          <a class="text-link" href="{{ route('department.management') }}">
           Read More <span>↗</span>
</a>
        </div>
      </article>

      <!-- Department of Languages -->
      <article class="department-card">
        <div class="department-image">
          <img
            src="images/faculty/management/hero/department-of-language.jpg"
            alt="Department of Languages"
            loading="lazy">
        </div>

        <div class="department-body">
          
          <h3>Department of Languages</h3>
          <p>
            Develop language, communication, and academic skills
            to support your educational and professional journey.
          </p>
          <a class="text-link" href="{{ route('department.languages') }}">
  Read More </span>↗<span>
</a>
        </div>
      </article>

    </div>
  </div>
</section>

<!-- Academic Staff Section -->
<section class="management-section staff-section" id="staff">
  <div class="management-container">

    <div class="section-heading">
      <span class="section-label">MEET OUR TEAM</span>
      <h2>Academic Staff Members</h2>
      <p>Meet the academic team supporting our students.</p>
    </div>

    <div class="staff-grid" id="staffGrid">

@foreach ($staffMembers as $member)
  <article class="staff-card">
    <div class="staff-photo-wrap">
      <img src="{{ $member->photo_url }}" alt="{{ $member->name }}"
           class="staff-photo" loading="lazy">
    </div>
    <div class="staff-info">
      <span class="staff-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
      <h3>{{ $member->name }}</h3>
      <p class="staff-role">{{ $member->role }}</p>
      <p class="staff-qualifications">{{ $member->qualifications }}</p>

      <a href="{{ route('staff.show', ['department' => $member->department, 'staff' => $member->slug]) }}" class="staff-btn">
        View Profile <span>→</span>
      </a>
    </div>
  </article>
@endforeach

    </div>

    

  </div>
</section>


        
    </section>
@endsection
