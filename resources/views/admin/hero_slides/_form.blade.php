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
    <!-- Left Column: Text & Highlights -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3 fw-bold">Banner Text & Content</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Top Badge Text</label>
                        <input type="text" name="badge" class="form-control"
                               value="{{ old('badge', $heroSlide->badge ?? '') }}"
                               placeholder="e.g. INTAKE NOW OPEN • SEPTEMBER 2026">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Image Alt Text (SEO)</label>
                        <input type="text" name="alt_text" class="form-control"
                               value="{{ old('alt_text', $heroSlide->alt_text ?? '') }}"
                               placeholder="e.g. Saegis Graduation Banner">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold small">Main Heading (Title) <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required
                               value="{{ old('title', $heroSlide->title ?? '') }}"
                               placeholder="e.g. Upgrade Your Qualification To A Degree">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold small">Subtitle / Description</label>
                        <textarea name="subtitle" rows="3" class="form-control"
                                  placeholder="Short supporting paragraph shown below the main heading...">{{ old('subtitle', $heroSlide->subtitle ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bullet Highlights Repeater -->
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <span class="fw-bold">Course / Feature Bullet Highlights</span>
                <button type="button" class="btn btn-sm btn-outline-primary" id="addHighlightBtn">
                    <i class="fas fa-plus me-1"></i> Add Bullet
                </button>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">Optional bullet points displayed over the banner (e.g., Tagline: <code>BSc (Hons)</code> | Text: <code>Business Management</code>).</p>

                @php
                    $highlights = old('highlights', $heroSlide->highlights ?? [['tagline' => '', 'text' => '']]);
                    if (empty($highlights)) {
                        $highlights = [['tagline' => '', 'text' => '']];
                    }
                @endphp

                <div id="highlightsContainer">
                    @foreach($highlights as $index => $item)
                        <div class="row g-2 mb-2 highlight-row align-items-center">
                            <div class="col-md-4">
                                <input type="text" name="highlights[{{ $index }}][tagline]" class="form-control form-control-sm"
                                       value="{{ $item['tagline'] ?? '' }}" placeholder="Tagline (e.g. BSc Hons)">
                            </div>
                            <div class="col-md-7">
                                <input type="text" name="highlights[{{ $index }}][text]" class="form-control form-control-sm"
                                       value="{{ $item['text'] ?? '' }}" placeholder="Highlight text (e.g. Computer Science)">
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-highlight-btn" title="Remove">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Media, CTA & Settings -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3 fw-bold">Banner Media</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Media Type <span class="text-danger">*</span></label>
                    <select name="media_type" id="mediaTypeSelect" class="form-select">
                        <option value="image" {{ old('media_type', $heroSlide->media_type ?? 'image') === 'image' ? 'selected' : '' }}>Image Banner (JPG / PNG / WebP)</option>
                        <option value="video" {{ old('media_type', $heroSlide->media_type ?? '') === 'video' ? 'selected' : '' }}>Video Background (MP4)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">
                        Upload Media File {!! isset($heroSlide) ? '<span class="text-muted fw-normal">(Leave empty to keep current)</span>' : '<span class="text-danger">*</span>' !!}
                    </label>
                    <input type="file" name="media_file" class="form-control" {{ isset($heroSlide) ? '' : 'required' }}>
                    <small class="text-muted d-block mt-1">Images: max 5MB (1920×800px recommended). Videos: MP4 max 50MB.</small>
                </div>

                @if(isset($heroSlide) && $heroSlide->media_path)
                    <div class="border rounded p-2 bg-light text-center">
                        <small class="text-muted d-block mb-1">Current Media:</small>
                        @if($heroSlide->media_type === 'video')
                            <video src="{{ asset($heroSlide->media_path) }}" class="w-100 rounded" style="max-height: 140px;" controls muted></video>
                        @else
                            <img src="{{ asset($heroSlide->media_path) }}" alt="Preview" class="img-fluid rounded" style="max-height: 140px;">
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white py-3 fw-bold">Button & Display Settings</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Button Label (CTA Text)</label>
                    <input type="text" name="cta_text" class="form-control"
                           value="{{ old('cta_text', $heroSlide->cta_text ?? 'Learn More') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Button Link URL</label>
                    <input type="text" name="cta_url" class="form-control"
                           value="{{ old('cta_url', $heroSlide->cta_url ?? '#') }}"
                           placeholder="e.g. /department-of-computing or #">
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_modal" id="isModalCheck" value="1"
                           {{ old('is_modal', $heroSlide->is_modal ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label small fw-semibold" for="isModalCheck">
                        Open "Apply / Enquire" Popup Modal on Click
                    </label>
                </div>

                <hr>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Display Order</label>
                        <input type="number" name="order" class="form-control"
                               value="{{ old('order', $heroSlide->order ?? ($nextOrder ?? 1)) }}" min="0">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Slide Duration (ms)</label>
                        <input type="number" name="duration" class="form-control" step="500"
                               value="{{ old('duration', $heroSlide->duration ?? 5000) }}" min="1000">
                    </div>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="isActiveCheck" value="1"
                           {{ old('is_active', $heroSlide->is_active ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label small fw-semibold" for="isActiveCheck">
                        Active (Visible on Homepage)
                    </label>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary py-2 fw-bold" style="background-color: #0b2545; border-color: #0b2545;">
                <i class="fas fa-save me-1"></i> {{ isset($heroSlide) ? 'Update Banner' : 'Save Banner' }}
            </button>
            <a href="{{ route('admin.hero-slides.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('highlightsContainer');
        const addBtn = document.getElementById('addHighlightBtn');
        let rowIndex = container.querySelectorAll('.highlight-row').length;

        addBtn.addEventListener('click', function () {
            const row = document.createElement('div');
            row.className = 'row g-2 mb-2 highlight-row align-items-center';
            row.innerHTML = `
                <div class="col-md-4">
                    <input type="text" name="highlights[${rowIndex}][tagline]" class="form-control form-control-sm" placeholder="Tagline (e.g. BSc Hons)">
                </div>
                <div class="col-md-7">
                    <input type="text" name="highlights[${rowIndex}][text]" class="form-control form-control-sm" placeholder="Highlight text">
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-highlight-btn" title="Remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            container.appendChild(row);
            rowIndex++;
        });

        container.addEventListener('click', function (e) {
            const removeBtn = e.target.closest('.remove-highlight-btn');
            if (removeBtn) {
                const rows = container.querySelectorAll('.highlight-row');
                if (rows.length > 1) {
                    removeBtn.closest('.highlight-row').remove();
                } else {
                    rows[0].querySelectorAll('input').forEach(input => input.value = '');
                }
            }
        });
    });
</script>
@endpush