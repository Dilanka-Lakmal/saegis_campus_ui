@extends('layouts.admin')

@section('title', 'Edit News & Event')
@section('page-title', 'Edit News / Event Article')

@section('content')
<form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.news._form')

    @if($news->images->isNotEmpty())
        <div class="card border-0 shadow-sm rounded-3 mt-4">
            <div class="card-header bg-white py-3 fw-bold">
                Existing Event Gallery Photos ({{ $news->images->count() }})
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($news->images as $img)
                        <div class="col-md-4 col-lg-3">
                            <div class="border rounded p-2 h-100 bg-light d-flex flex-column">
                                <img src="{{ asset($img->image_path) }}" alt="Gallery"
                                     class="img-fluid rounded mb-2 object-fit-cover" style="height: 130px; width: 100%;">
                                <input type="text" name="existing_captions[{{ $img->id }}]"
                                       value="{{ $img->caption }}"
                                       class="form-control form-control-sm mb-2" placeholder="Caption">
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div class="input-group input-group-sm" style="width: 95px;">
                                        <span class="input-group-text">Ord</span>
                                        <input type="number" name="existing_orders[{{ $img->id }}]"
                                               value="{{ $img->sort_order }}" class="form-control">
                                    </div>
                                    <button type="submit" form="delete-img-{{ $img->id }}"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Delete this gallery photo?');">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</form>

{{-- Separate delete forms placed outside the main update form to keep valid HTML --}}
@foreach($news->images as $img)
    <form id="delete-img-{{ $img->id }}"
          action="{{ route('admin.news.images.destroy', [$news, $img]) }}"
          method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>
@endforeach
@endsection