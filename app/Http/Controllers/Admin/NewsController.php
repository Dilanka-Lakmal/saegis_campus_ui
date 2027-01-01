<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    private array $categories = [
        'Campus Events',
        'Clubs & Societies',
        'Academic & Research',
        'Global Partnerships',
        'Sports & Achievements',
        'Community & CSR',
    ];

    // 1. List all news & events with optional search & category filter
    public function index(Request $request)
    {
        $query = News::withCount('images')
            ->orderBy('published_date', 'desc')
            ->orderBy('id', 'desc');

        if ($search = trim($request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ILIKE', "%{$search}%")
                  ->orWhere('organizer', 'ILIKE', "%{$search}%");
            });
        }

        if ($category = $request->input('category')) {
            if ($category !== 'all') {
                $query->where('category', $category);
            }
        }

        $newsItems = $query->paginate(12)->withQueryString();
        $categories = $this->categories;

        return view('admin.news.index', compact('newsItems', 'categories'));
    }

    // 2. Show create form
    public function create()
    {
        $categories = $this->categories;
        return view('admin.news.create', compact('categories'));
    }

    // 3. Store new article + optional gallery images
    public function store(Request $request)
    {
        $validated = $this->validateNews($request, true);

        // Generate a unique slug from title (or custom slug if entered)
        $baseSlug = Str::slug($request->input('slug') ?: $validated['title']);
        $validated['slug'] = $this->makeUniqueSlug($baseSlug);

        // Upload main cover image
        $validated['main_image'] = $this->uploadImage($request->file('main_image_file'));
        unset($validated['main_image_file'], $validated['gallery_images']);

        $validated['is_featured']  = $request->boolean('is_featured');
        $validated['is_published'] = $request->boolean('is_published');

        $news = News::create($validated);

        // Save any uploaded gallery photos
        $this->saveGalleryUploads($request, $news);

        return redirect()->route('admin.news.index')
            ->with('success', 'News / Event article published successfully!');
    }

    // 4. Show edit form
    public function edit(News $news)
    {
        $news->load('images');
        $categories = $this->categories;
        return view('admin.news.edit', compact('news', 'categories'));
    }

    // 5. Update existing article + gallery
    public function update(Request $request, News $news)
    {
        $validated = $this->validateNews($request, false);

        // Update slug if changed, keeping it unique
        $baseSlug = Str::slug($request->input('slug') ?: $validated['title']);
        $validated['slug'] = $this->makeUniqueSlug($baseSlug, $news->id);

        // Replace cover image if a new one was uploaded
        if ($request->hasFile('main_image_file')) {
            $this->deleteFileIfLocal($news->main_image);
            $validated['main_image'] = $this->uploadImage($request->file('main_image_file'));
        }
        unset($validated['main_image_file'], $validated['gallery_images']);

        $validated['is_featured']  = $request->boolean('is_featured');
        $validated['is_published'] = $request->boolean('is_published');

        $news->update($validated);

        // Update captions/order of existing gallery photos
        if ($request->has('existing_captions')) {
            foreach ($request->input('existing_captions', []) as $imageId => $caption) {
                NewsImage::where('id', $imageId)
                    ->where('news_id', $news->id)
                    ->update([
                        'caption'    => $caption,
                        'sort_order' => (int) ($request->input("existing_orders.{$imageId}", 0)),
                    ]);
            }
        }

        // Save any newly uploaded gallery photos
        $this->saveGalleryUploads($request, $news);

        return redirect()->route('admin.news.edit', $news)
            ->with('success', 'Article updated successfully!');
    }

    // 6. Delete a single gallery image (called from Edit screen)
    public function destroyImage(News $news, NewsImage $image)
    {
        if ($image->news_id === $news->id) {
            $this->deleteFileIfLocal($image->image_path);
            $image->delete();
        }

        return redirect()->route('admin.news.edit', $news)
            ->with('success', 'Gallery photo removed.');
    }

    // 7. Delete article + all its physical images
    public function destroy(News $news)
    {
        $this->deleteFileIfLocal($news->main_image);

        foreach ($news->images as $img) {
            $this->deleteFileIfLocal($img->image_path);
        }

        $news->delete(); // Cascade deletes news_images rows in PostgreSQL

        return redirect()->route('admin.news.index')
            ->with('success', 'News / Event article deleted.');
    }

    // =========================================================
    // HELPER METHODS
    // =========================================================

    private function validateNews(Request $request, bool $isCreate): array
    {
        $coverRule = $isCreate
            ? 'required|image|mimes:jpg,jpeg,png,webp|max:5120'
            : 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120';

        return $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255',
            'category'         => 'required|string|max:100',
            'excerpt'          => 'required|string|max:500',
            'content'          => 'required|string',
            'main_image_file'  => $coverRule,
            'published_date'   => 'required|date',
            'location'         => 'nullable|string|max:255',
            'organizer'        => 'nullable|string|max:255',
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
    }

    private function uploadImage($file): string
    {
        $folder = 'images/news';
        $destination = public_path($folder);

        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        $filename = time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $file->move($destination, $filename);

        return $folder . '/' . $filename;
    }

    private function saveGalleryUploads(Request $request, News $news): void
    {
        if (!$request->hasFile('gallery_images')) {
            return;
        }

        $captions = $request->input('gallery_captions', []);
        $nextOrder = ($news->images()->max('sort_order') ?? 0) + 1;

        foreach ($request->file('gallery_images') as $index => $file) {
            if ($file && $file->isValid()) {
                $path = $this->uploadImage($file);
                NewsImage::create([
                    'news_id'    => $news->id,
                    'image_path' => $path,
                    'caption'    => $captions[$index] ?? null,
                    'sort_order' => $nextOrder++,
                ]);
            }
        }
    }

    private function deleteFileIfLocal(?string $relativePath): void
    {
        if ($relativePath && !Str::startsWith($relativePath, ['http://', 'https://'])) {
            $fullPath = public_path($relativePath);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }

    private function makeUniqueSlug(string $baseSlug, ?int $ignoreId = null): string
    {
        $slug = $baseSlug ?: 'news-' . time();
        $original = $slug;
        $counter = 2;

        while (
            News::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $original . '-' . $counter++;
        }

        return $slug;
    }
}