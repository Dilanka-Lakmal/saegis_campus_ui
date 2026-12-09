@extends('layouts.app')

@section('title', 'Faculty of Computing & Technology')

@section('content')
    <section class="faculty-page">

<!-- Departments Section -->
<section class="computing-section" id="departments">
  <div class="computing-container">

    <div class="section-heading">
      <span class="section-label">DISCOVER YOUR PATH</span>
      <h2>Our Departments</h2>
      <p>
        Explore the departments within the Faculty of Computing
        and Technology and discover your academic path.
      </p>
    </div>

    <div class="department-grid">

      <!-- Department of Computing -->
      <article class="department-card">
        <div class="department-image">
          <img
            src="images/faculty/computing/hero/department-of-computing.jpg"
            alt="Department of Computing"
            loading="lazy">
        </div>

        <div class="department-body">
          <h3>Department of Computing</h3>
          <p>
            Explore software engineering, programming, information
            technology, databases, computer networks, and software
            development to build practical computing skills.
          </p>
          <a class="text-link" href="department-of-computing">
            Explore Programmes <span>↗</span>
          </a>
        </div>
      </article>

      <!-- Department of Technology -->
      <article class="department-card">
        <div class="department-image">
          <img
            src="images/faculty/computing/hero/department-of-technology.png"
            alt="Department of Technology"
            loading="lazy">
        </div>

        <div class="department-body">
          <h3>Department of Technology</h3>
          <p>
            Discover technology-focused learning, digital innovation,
            emerging technologies, and practical technical skills
            for solving real-world problems.
          </p>
          <a class="text-link" href="#">
            Explore Programmes <span>↗</span>
          </a>
        </div>
      </article>

    </div>
  </div>
</section>

<!-- Academic Staff Section -->
<section class="computing-section staff-section" id="staff">
  <div class="computing-container">

    <div class="section-heading">
      <span class="section-label">MEET OUR TEAM</span>
      <h2>Academic Staff Members</h2>
      <p>
        Meet the academic team supporting our computing students.
      </p>
    </div>

  
  
<div class="staff-grid" id="staffGrid">
  @foreach ($staffMembers as $member)
    <article class="staff-card">
      <div class="staff-photo-wrap">
        <img src="{{ asset('images/faculty/computing/staff/' . $member->photo) }}"
             alt="{{ $member->name }}"
             class="staff-photo" loading="lazy">
      </div>
      <div class="staff-info">
        <span class="staff-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
        <h3>{{ $member->name }}</h3>
        <p class="staff-role">{{ $member->role }}</p>
        <p class="staff-qualifications">{{ $member->qualifications }}</p>

        <a href="{{ route('staff.show', $member->slug) }}" class="staff-btn">
          View Profile <span>→</span>
        </a>
      </div>
    </article>
  @endforeach
</div>

    <p class="no-results" id="noResults" hidden>
      No academic staff members match your search.
    </p>

  </div>
</section>


        
        
    </section>
@endsection
