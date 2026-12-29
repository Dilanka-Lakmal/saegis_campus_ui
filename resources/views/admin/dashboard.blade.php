@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
    <!-- Welcome Banner -->
    <div class="card border-0 shadow-sm mb-4 text-white" style="background: linear-gradient(135deg, #0b2545 0%, #134074 100%); border-radius: 12px;">
        <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1">Welcome back, {{ Auth::user()->name }}!</h4>
                <p class="mb-0 text-white-50">Manage Saegis Campus faculties, programmes, academic staff, news, and banners from one place.</p>
            </div>
            <span class="badge bg-light text-dark px-3 py-2">
                <i class="fas fa-calendar-alt me-1 text-primary"></i> {{ now()->format('l, d M Y') }}
            </span>
        </div>
    </div>

    <!-- Live Database Statistics Grid -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Total Courses</div>
                        <h3 class="fw-bold mb-0">{{ $stats['courses'] }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="fas fa-sitemap"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Departments</div>
                        <h3 class="fw-bold mb-0">{{ $stats['departments'] }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="fas fa-chalkboard-user"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Academic Staff</div>
                        <h3 class="fw-bold mb-0">{{ $stats['staff'] }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">News & Events</div>
                        <h3 class="fw-bold mb-0">{{ $stats['news'] }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                        <i class="fas fa-building-columns"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Faculties</div>
                        <h3 class="fw-bold mb-0">{{ $stats['faculties'] }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Course Categories</div>
                        <h3 class="fw-bold mb-0">{{ $stats['categories'] }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="fas fa-images"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Hero Banners</div>
                        <h3 class="fw-bold mb-0">{{ $stats['hero_slides'] }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="fas fa-quote-left"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Testimonials</div>
                        <h3 class="fw-bold mb-0">{{ $stats['testimonials'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Data Tables -->
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="fas fa-graduation-cap text-primary me-2"></i>Recently Updated Courses</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th>Course Title</th>
                                <th>Department</th>
                                <th>Category</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse($recentCourses as $course)
                                <tr>
                                    <td class="fw-semibold">{{ Str::limit($course->title, 42) }}</td>
                                    <td>{{ $course->department->name ?? '—' }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $course->category->name ?? '—' }}</span></td>
                                    <td>
                                        @if($course->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Hidden</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">No courses found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="fas fa-newspaper text-warning me-2"></i>Latest News & Events</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th>Headline</th>
                                <th>Category</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse($recentNews as $item)
                                <tr>
                                    <td class="fw-semibold">{{ Str::limit($item->title, 45) }}</td>
                                    <td><span class="badge bg-info bg-opacity-10 text-info">{{ $item->category ?? 'General' }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-center text-muted py-3">No news articles found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection