<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class HeroSlideController extends Controller
{
    // 1. Show all hero banners ordered by display order
    public function index()
    {
        $slides = HeroSlide::orderBy('order')->orderBy('id')->get();
        return view('admin.hero_slides.index', compact('slides'));
    }

    // 2. Show form to create a new banner
    public function create()
    {
        $nextOrder = (HeroSlide::max('order') ?? 0) + 1;
        return view('admin.hero_slides.create', compact('nextOrder'));
    }

    // 3. Validate and save new banner to PostgreSQL
    public function store(Request $request)
    {
        $validated = $this->validateSlide($request, true);

        // Handle file upload (saved directly in public/images/banners or public/videos)
        $validated['media_path'] = $this->uploadMedia($request->file('media_file'), $validated['media_type']);
        unset($validated['media_file']); // Remove the temporary file object before DB insert

        // Clean up empty highlight rows and re-index array
        $validated['highlights'] = $this->formatHighlights($request->input('highlights', []));
        $validated['is_modal']   = $request->boolean('is_modal');
        $validated['is_active']  = $request->boolean('is_active');
        $validated['duration']   = $validated['duration'] ?? 5000;
        $validated['order']      = $validated['order'] ?? 0;

        HeroSlide::create($validated);

        return redirect()->route('admin.hero-slides.index')
            ->with('success', 'New hero banner created successfully!');
    }

    // 4. Show form to edit an existing banner
    public function edit(HeroSlide $heroSlide)
    {
        return view('admin.hero_slides.edit', compact('heroSlide'));
    }

    // 5. Update existing banner
    public function update(Request $request, HeroSlide $heroSlide)
    {
        $validated = $this->validateSlide($request, false);

        // If admin uploaded a new image/video, replace the old file
        if ($request->hasFile('media_file')) {
            $this->deleteOldFile($heroSlide->media_path);
            $validated['media_path'] = $this->uploadMedia($request->file('media_file'), $validated['media_type']);
        }
        unset($validated['media_file']); // Remove the temporary file object before DB update

        $validated['highlights'] = $this->formatHighlights($request->input('highlights', []));
        $validated['is_modal']   = $request->boolean('is_modal');
        $validated['is_active']  = $request->boolean('is_active');
        $validated['duration']   = $validated['duration'] ?? 5000;
        $validated['order']      = $validated['order'] ?? 0;

        $heroSlide->update($validated);

        return redirect()->route('admin.hero-slides.index')
            ->with('success', 'Hero banner updated successfully!');
    }

    // 6. Delete banner and clean up its media file
    public function destroy(HeroSlide $heroSlide)
    {
        $this->deleteOldFile($heroSlide->media_path);
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')
            ->with('success', 'Hero banner deleted.');
    }

    // =========================================================
    // HELPER METHODS
    // =========================================================

    private function validateSlide(Request $request, bool $isCreate): array
    {
        $fileRule = $isCreate ? 'required|file|' : 'nullable|file|';
        $mimeRule = $request->input('media_type') === 'video'
            ? 'mimes:mp4,webm|max:51200'   // Up to 50MB for videos
            : 'mimes:jpg,jpeg,png,webp|max:5120'; // Up to 5MB for images

        return $request->validate([
            'media_type' => 'required|in:image,video',
            'media_file' => $fileRule . $mimeRule,
            'alt_text'   => 'nullable|string|max:255',
            'badge'      => 'nullable|string|max:255',
            'title'      => 'required|string|max:255',
            'subtitle'   => 'nullable|string',
            'cta_text'   => 'nullable|string|max:100',
            'cta_url'    => 'nullable|string|max:255',
            'duration'   => 'nullable|integer|min:1000|max:60000',
            'order'      => 'nullable|integer|min:0',
        ]);
    }

    private function uploadMedia($file, string $mediaType): string
    {
        $folder = $mediaType === 'video' ? 'videos' : 'images/banners';
        $destination = public_path($folder);

        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        $filename = time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $file->move($destination, $filename);

        return $folder . '/' . $filename;
    }

    private function deleteOldFile(?string $relativePath): void
    {
        if ($relativePath && File::exists(public_path($relativePath))) {
            File::delete(public_path($relativePath));
        }
    }

    private function formatHighlights(array $rows): array
    {
        $cleaned = [];
        foreach ($rows as $row) {
            $tagline = trim($row['tagline'] ?? '');
            $text    = trim($row['text'] ?? '');
            if ($tagline !== '' || $text !== '') {
                $cleaned[] = [
                    'tagline' => $tagline,
                    'text'    => $text,
                ];
            }
        }
        return $cleaned;
    }
}