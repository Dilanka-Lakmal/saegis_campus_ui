@extends('layouts.admin')

@section('title', 'Hero Banners')
@section('page-title', 'Hero Banners Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-muted mb-0">Manage the homepage image and video slider banners.</p>
    </div>
    <a href="{{ route('admin.hero-slides.create') }}" class="btn btn-primary fw-semibold" style="background-color: #0b2545; border-color: #0b2545;">
        <i class="fas fa-plus me-1"></i> Add New Banner
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase">
                <tr>
                    <th style="width: 70px;">Order</th>
                    <th style="width: 150px;">Preview</th>
                    <th>Title & Badge</th>
                    <th>Type</th>
                    <th>CTA Button</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($slides as $slide)
                    <tr>
                        <td><span class="badge bg-light text-dark border fs-6">{{ $slide->order }}</span></td>
                        <td>
                            @if($slide->media_type === 'video')
                                <div class="bg-dark text-white rounded d-flex align-items-center justify-content-center" style="width: 130px; height: 72px;">
                                    <div class="text-center small">
                                        <i class="fas fa-film fa-lg d-block mb-1 text-info"></i>
                                        <span>MP4 Video</span>
                                    </div>
                                </div>
                            @else
                                <img src="{{ asset($slide->media_path) }}" alt="{{ $slide->title }}"
                                     class="rounded border object-fit-cover" style="width: 130px; height: 72px;"
                                     onerror="this.onerror=null;this.src='{{ asset('images/news/news-placeholder.jpg') }}';">
                            @endif
                        </td>
                        <td>
                            @if($slide->badge)
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-1">{{ $slide->badge }}</span>
                            @endif
                            <div class="fw-bold text-dark">{{ $slide->title }}</div>
                            <small class="text-muted">{{ Str::limit($slide->subtitle, 65) }}</small>
                        </td>
                        <td>
                            @if($slide->media_type === 'video')
                                <span class="badge bg-dark"><i class="fas fa-video me-1"></i> Video</span>
                            @else
                                <span class="badge bg-info text-dark"><i class="fas fa-image me-1"></i> Image ({{ $slide->duration / 1000 }}s)</span>
                            @endif
                        </td>
                        <td class="small">
                            <div class="fw-semibold">{{ $slide->cta_text ?: 'None' }}</div>
                            <span class="text-muted">
                                {{ $slide->is_modal ? 'Opens Enquiry Modal' : ($slide->cta_url ?? '#') }}
                            </span>
                        </td>
                        <td>
                            @if($slide->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Hidden</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this hero banner?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            No hero banners found. Click <strong>Add New Banner</strong> to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection