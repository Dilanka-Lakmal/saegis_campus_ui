@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <!-- Left Column: Article Text & Gallery -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3 fw-bold">Article Content</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Headline / Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" required
                           value="{{ old('title', $news->title ?? '') }}"
                           placeholder="e.g. Saegis Inter-Faculty Sports Fiesta 2027">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">URL Slug <span class="text-muted fw-normal">(Optional — auto-generated from title if left empty)</span></label>
                    <input type="text" name="slug" class="form-control form-control-sm"
                           value="{{ old('slug', $news->slug ?? '') }}"
                           placeholder="e.g. saegis-inter-faculty-sports-fiesta-2027">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Short Summary (Excerpt) <span class="text-danger">*</span></label>
                    <textarea name="excerpt" rows="2" class="form-control" required maxlength="500"
                              placeholder="2-line summary shown on news cards...">{{ old('excerpt', $news->excerpt ?? '') }}</textarea>
                </div>

                <div class="mb-0">
                    <label class="form-label fw-semibold small">Full Article Description <span class="text-danger">*</span></label>
                    <textarea name="content" rows="10" class="form-control" required
                              placeholder="Write the full event report or news story here...">{{ old('content', $news->content ?? '') }}</textarea>
                    <small class="text-muted">Tip: Separate paragraphs with a blank line for clean spacing.</small>
                </div>
            </div>
        </div>

        <!-- Event Gallery Photos -->
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="fas fa-images text-primary me-1"></i> Event Photo Gallery (Optional)</span>
                <button type="button" class="btn btn-sm btn-outline-primary" id="addGalleryRowBtn">
                    <i class="fas fa-plus me-1"></i> Add Photo Slot
                </button>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">Upload extra event photos shown in the gallery section inside the article page.</p>

                <div id="galleryUploadContainer">
                    <div class="row g-2 mb-2 gallery-upload-row align-items-center">
                        <div class="col-md-6">
                            <input type="file" name="gallery_images[]" class="form-control form-control-sm" accept="image/*">
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="gallery_captions[]" class="form-control form-control-sm" placeholder="Photo caption (optional)">
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-gallery-row" title="Remove">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Cover Image, Metadata & Publish Settings -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3 fw-bold">Cover Image</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">
                        Upload Cover Photo {!! isset($news) ? '<span class="text-muted fw-normal">(Leave empty to keep current)</span>' : '<span class="text-danger">*</span>' !!}
                    </label>
                    <input type="file" name="main_image_file" class="form-control" accept="image/*" {{ isset($news) ? '' : 'required' }}>
                    <small class="text-muted d-block mt-1">JPG, PNG, or WebP (max 5MB).</small>
                </div>

                @if(isset($news) && $news->main_image)
                    <div class="border rounded p-2 bg-light text-center">
                        <small class="text-muted d-block mb-1">Current Cover:</small>
                        <img src="{{ asset($news->main_image) }}" alt="Cover Preview" class="img-fluid rounded" style="max-height: 150px;">
                    </div>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3 fw-bold">Event Details & Publishing</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                    <select name="category" class="form-select" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category', $news->category ?? '') === $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Published Date <span class="text-danger">*</span></label>
                    <input type="date" name="published_date" class="form-control" required
                           value="{{ old('published_date', isset($news) ? $news->published_date->format('Y-m-d') : now()->format('Y-m-d')) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Organizer / Club / Faculty</label>
                    <input type="text" name="organizer" class="form-control"
                           value="{{ old('organizer', $news->organizer ?? '') }}"
                           placeholder="e.g. Student Council / Tourism Club">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Venue / Location</label>
                    <input type="text" name="location" class="form-control"
                           value="{{ old('location', $news->location ?? '') }}"
                           placeholder="e.g. 8th Floor Auditorium, Saegis Campus">
                </div>

                <hr>

                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="is_published" id="isPublishedCheck" value="1"
                           {{ old('is_published', $news->is_published ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label small fw-semibold" for="isPublishedCheck">
                        Published (Visible to Public)
                    </label>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_featured" id="isFeaturedCheck" value="1"
                           {{ old('is_featured', $news->is_featured ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label small fw-semibold" for="isFeaturedCheck">
                        Mark as Featured Story
                    </label>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary py-2 fw-bold" style="background-color: #0b2545; border-color: #0b2545;">
                <i class="fas fa-save me-1"></i> {{ isset($news) ? 'Update Article' : 'Publish Article' }}
            </button>
            <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('galleryUploadContainer');
        const addBtn = document.getElementById('addGalleryRowBtn');

        addBtn.addEventListener('click', function () {
            const row = document.createElement('div');
            row.className = 'row g-2 mb-2 gallery-upload-row align-items-center';
            row.innerHTML = `
                <div class="col-md-6">
                    <input type="file" name="gallery_images[]" class="form-control form-control-sm" accept="image/*">
                </div>
                <div class="col-md-5">
                    <input type="text" name="gallery_captions[]" class="form-control form-control-sm" placeholder="Photo caption (optional)">
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-gallery-row" title="Remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            container.appendChild(row);
        });

        container.addEventListener('click', function (e) {
            const btn = e.target.closest('.remove-gallery-row');
            if (btn) {
                const rows = container.querySelectorAll('.gallery-upload-row');
                if (rows.length > 1) {
                    btn.closest('.gallery-upload-row').remove();
                } else {
                    rows[0].querySelectorAll('input').forEach(i => i.value = '');
                }
            }
        });
    });
</script>
@endpush