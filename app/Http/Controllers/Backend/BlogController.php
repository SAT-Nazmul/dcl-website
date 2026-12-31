<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Support\RichText;
use App\Support\StoredImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $category = (string) $request->query('category', '');
        $blogs = Blog::query()
            ->with('category')
            ->when($q !== '', fn ($query) => $query->where(function ($inner) use ($q) {
                $inner->where('title', 'like', "%{$q}%")->orWhere('excerpt', 'like', "%{$q}%")->orWhere('slug', 'like', "%{$q}%");
            }))
            ->when(in_array($status, ['published', 'draft'], true), fn ($query) => $query->where('status', $status))
            ->when($category !== '', fn ($query) => $query->whereHas('category', fn ($inner) => $inner->where('slug', $category)))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('backend.blog.index', [
            'blogs' => $blogs,
            'categories' => BlogCategory::query()->orderBy('name')->get(),
            'q' => $q,
            'status' => $status,
            'category' => $category,
            'deleting' => $request->filled('delete') ? Blog::query()->find($request->integer('delete')) : null,
        ]);
    }

    public function create(): View
    {
        $categories = BlogCategory::query()->orderBy('name')->get();

        return view('backend.blog.form', [
            'blog' => new Blog(['status' => 'draft', 'blog_category_id' => $categories->first()?->id]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $blog = Blog::query()->create($this->validated($request) + ['author_id' => $request->user()->id]);
        $this->syncImage($request, $blog);

        return $this->saved($request, $blog->title.' was saved');
    }

    public function edit(Blog $blog): View
    {
        return view('backend.blog.form', [
            'blog' => $blog,
            'categories' => BlogCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $blog->update($this->validated($request, $blog));
        $this->syncImage($request, $blog);

        return $this->saved($request, $blog->title.' was saved');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $title = $blog->title;
        $blog->delete();

        return redirect()->route('admin.blog.index')->with('toast', $title.' was deleted');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Blog $blog = null): array
    {
        $request->merge(['body' => RichText::incoming($request->input('body'))]);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('blogs', 'slug')->ignore($blog?->id)],
            'excerpt' => ['required', 'string', 'max:300'],
            'body' => ['required', 'string'],
            'blog_category_id' => ['required', 'exists:blog_categories,id'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'source_url' => ['nullable', 'url', 'max:240'],
            'issuing_authority' => ['nullable', 'string', 'max:160'],
            'reference' => ['nullable', 'string', 'max:160'],
            'effective_on' => ['nullable', 'date'],
            'verification_note' => ['nullable', 'string', 'max:500'],
            'seo_title' => ['nullable', 'string', 'max:160'],
            'seo_description' => ['nullable', 'string', 'max:240'],
        ] + StoredImage::rules());
        unset($data['image'], $data['remove_image']);
        $data['slug'] = Str::slug($data['slug'] ?: $data['title']);
        $data['published_at'] = $data['status'] === 'published' ? ($blog?->published_at ?? now()) : null;

        return $data;
    }

    private function syncImage(Request $request, Blog $blog): void
    {
        $path = StoredImage::replace($blog->image, $request->file('image'), 'blogs', $request->boolean('remove_image'));
        if ($path !== $blog->image) {
            $blog->update(['image' => $path]);
        }
    }

    private function saved(Request $request, string $message): RedirectResponse
    {
        if ($request->boolean('another')) {
            return redirect()->route('admin.blog.create')->with('toast', $message);
        }

        return redirect()->route('admin.blog.index')->with('toast', $message);
    }
}
