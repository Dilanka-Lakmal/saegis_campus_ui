@extends('layouts.admin')

@section('title', 'News & Events')
@section('page-title', 'News & Events Management')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <p class="text-muted mb-0">Publish campus news, events, and photo galleries.</p>
    </div>
    <a href="{{ route('admin.news.create') }}" class="btn btn-primary fw-semibold" style="background-color: #0b2545; border-color: #0b2545;">
        <i class="fas fa-plus me-1"></i> Publish New Article
    </a>
</div>

<!-- Filter Bar -->
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('admin.news.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm"
                       placeholder="Search by title or organizer...">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select form-select-sm">
                    <option value="all">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                @if(request()->filled('search') || (request()->filled('category') && request('category') !== 'all'))
                    <a href="{{ route('admin.news.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Articles Table -->
<div class="card border-0 shadow-sm rounded-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-uppercase">
                <tr>
                    <th style="width: 110px;">Cover</th>
                    <th>Title & Organizer</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Gallery</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 160px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($newsItems as $item)
                    <tr>
                        <td>
                            <img src="{{ asset($item->main_image) }}" alt="{{ $item->title }}"
                                 class="rounded border object-fit-cover" style="width: 95px; height: 60px;"
                                 onerror="this.onerror=null;this.src='{{ asset('images/news/news-placeholder.jpg') }}';">
                        </td>
                        <td>
                            <div class="fw-bold text-dark">
                                {{ Str::limit($item->title, 55) }}
                                @if($item->is_featured)
                                    <span class="badge bg-warning text-dark ms-1" title="Featured"><i class="fas fa-star"></i></span>
                                @endif
                            </div>
                            <small class="text-muted">
                                @if($item->organizer) <i class="fas fa-users me-1"></i>{{ $item->organizer }} &bull; @endif
                                <i class="fas fa-eye me-1"></i>{{ number_format($item->views_count) }} views
                            </small>
                        </td>
                        <td><span class="badge bg-info bg-opacity-10 text-info border border-info-subtle">{{ $item->category }}</span></td>
                        <td class="small text-nowrap">{{ $item->published_date->format('d M Y') }}</td>
                        <td class="small">
                            <span class="badge bg-light text-dark border">
                                <i class="fas fa-images text-primary me-1"></i> {{ $item->images_count }}
                            </span>
                        </td>
                        <td>
                            @if($item->is_published)
                                <span class="badge bg-success">Published</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('news.show', $item->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary me-1" title="View on Site">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                            <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.news.destroy', $item) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this article and all its gallery images?');">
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
                            No news articles found. Click <strong>Publish New Article</strong> to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($newsItems->hasPages())
        <div class="card-footer bg-white">
            {{ $newsItems->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection