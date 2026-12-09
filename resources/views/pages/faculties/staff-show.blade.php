@extends('layouts.app')

@section('title', $staff->name)

@section('content')
<section class="computing-section profile-section">
  <div class="computing-container">

    <a href="{{ url('faculty-of-computing') }}#staff" class="back-link">← Back to Academic Staff</a>

    {{-- Part 1: header --}}
    <div class="profile-header">
      <img src="{{ asset('images/faculty/computing/staff/' . $staff->photo) }}"
           alt="{{ $staff->name }}" class="profile-photo">
      <div>
        <h1>{{ $staff->name }}</h1>
        <p class="staff-role">{{ $staff->role }}</p>
        <p class="staff-qualifications">{{ $staff->qualifications }}</p>
        @if ($staff->email)
          <a href="mailto:{{ $staff->email }}" class="staff-btn">Email</a>
        @endif
      </div>
    </div>

    <div class="profile-tabs-layout">

      {{-- Part 2: tab buttons --}}
      <nav class="profile-tabs">
        @foreach (\App\Models\StaffMember::SECTIONS as $key => $label)
          <button type="button"
                  class="profile-tab {{ $loop->first ? 'active' : '' }}"
                  data-target="tab-{{ $key }}">
            {{ $label }}
          </button>
        @endforeach
      </nav>

      {{-- Part 3: tab panels --}}
      <div class="profile-panels">
        @foreach (\App\Models\StaffMember::SECTIONS as $key => $label)
          <div class="profile-panel {{ $loop->first ? 'active' : '' }}" id="tab-{{ $key }}">
            <h2>{{ $label }}</h2>

            @forelse ($itemsBySection->get($key, collect()) as $item)
              <div class="profile-item">
                <h4>
                  @if ($item->url)
                    <a href="{{ $item->url }}" target="_blank" rel="noopener">{{ $item->title }}</a>
                  @else
                    {{ $item->title }}
                  @endif
                  @if ($item->year)
                    <span class="item-year">({{ $item->year }})</span>
                  @endif
                </h4>
                @if ($item->description)
                  <p>{{ $item->description }}</p>
                @endif
              </div>
            @empty
              <p class="empty-note">No information available yet.</p>
            @endforelse
          </div>
        @endforeach
      </div>

    </div>
  </div>
</section>

{{-- Part 4: tab switching --}}
<script>
  document.querySelectorAll('.profile-tab').forEach(tab => {
    tab.addEventListener('click', () => {
      document.querySelectorAll('.profile-tab, .profile-panel')
              .forEach(el => el.classList.remove('active'));
      tab.classList.add('active');
      document.getElementById(tab.dataset.target).classList.add('active');
    });
  });
</script>
@endsection