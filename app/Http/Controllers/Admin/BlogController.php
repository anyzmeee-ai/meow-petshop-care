<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    /**
     * Display a listing of blog posts.
     */
    public function index(Request $request): View
    {
        $query = Post::with('user');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        if ($status = $request->input('status')) {
            if ($status === 'published') {
                $query->where('is_published', true);
            } elseif ($status === 'draft') {
                $query->where('is_published', false);
            }
        }

        $dateFrom = trim((string) $request->input('date_from', ''));
        if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) && strtotime($dateFrom) !== false) {
            $query->whereRaw('DATE(COALESCE(published_at, created_at)) >= ?', [$dateFrom]);
        }

        $dateTo = trim((string) $request->input('date_to', ''));
        if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo) && strtotime($dateTo) !== false) {
            $query->whereRaw('DATE(COALESCE(published_at, created_at)) <= ?', [$dateTo]);
        }

        $sort = (string) $request->input('sort', 'latest');
        if ($sort === 'oldest') {
            $query->oldest()->orderBy('id');
        } else {
            $query->latest()->orderByDesc('id');
        }

        $posts = $query->paginate(10)->withQueryString();

        $totalPosts = Post::count();
        $publishedCount = Post::where('is_published', true)->count();
        $draftCount = Post::where('is_published', false)->count();
        $categories = Post::distinct()->pluck('category')->filter()->values();

        return view('pages.admin.blogs.index', compact(
            'posts',
            'totalPosts',
            'publishedCount',
            'draftCount',
            'categories'
        ));
    }

    /**
     * Store a newly created blog post.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:180',
            'category' => 'required|string|max:80',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'thumbnail' => 'nullable|string|max:255',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_published' => 'nullable|boolean',
        ]);

        $thumbnail = $validated['thumbnail'] ?? null;
        if ($request->hasFile('thumbnail_file')) {
            $path = $request->file('thumbnail_file')->store('posts', 'public');
            $thumbnail = 'storage/'.$path;
        }

        if (! $thumbnail) {
            $thumbnail = 'images/rc-babycat.jpg';
        }

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug ?: 'artikel-'.time();
        $counter = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $isPublished = $request->boolean('is_published');
        $userId = Auth::id() ?? User::where('role', 'admin')->value('id') ?? User::first()?->id ?? 1;

        $post = Post::create([
            'user_id' => $userId,
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'thumbnail' => $thumbnail,
            'excerpt' => $validated['excerpt'] ?? Str::limit(strip_tags($validated['content']), 160),
            'content' => $validated['content'],
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ]);

        return redirect()->route('admin.blogs.index')
            ->with('status', "Artikel \"{$post->title}\" berhasil ditambahkan ke Kelola Blog!");
    }

    /**
     * Update the specified blog post.
     */
    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:180',
            'category' => 'required|string|max:80',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'thumbnail' => 'nullable|string|max:255',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_published' => 'nullable|boolean',
        ]);

        $thumbnail = $post->thumbnail;
        if ($request->hasFile('thumbnail_file')) {
            $path = $request->file('thumbnail_file')->store('posts', 'public');
            $thumbnail = 'storage/'.$path;
        } elseif ($request->filled('thumbnail')) {
            $thumbnail = $validated['thumbnail'];
        }

        if ($post->title !== $validated['title']) {
            $baseSlug = Str::slug($validated['title']);
            $slug = $baseSlug ?: 'artikel-'.time();
            $counter = 1;
            while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $post->slug = $slug;
        }

        $isPublished = $request->boolean('is_published');
        if ($isPublished && ! $post->published_at) {
            $post->published_at = now();
        }

        $post->update([
            'title' => $validated['title'],
            'slug' => $post->slug,
            'category' => $validated['category'],
            'thumbnail' => $thumbnail,
            'excerpt' => $validated['excerpt'] ?? Str::limit(strip_tags($validated['content']), 160),
            'content' => $validated['content'],
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($post->published_at ?? now()) : null,
        ]);

        return redirect()->route('admin.blogs.index')
            ->with('status', "Artikel \"{$post->title}\" berhasil diperbarui!");
    }

    /**
     * Remove the specified blog post.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $title = $post->title;
        $post->delete();

        return redirect()->route('admin.blogs.index')
            ->with('status', "Artikel \"{$title}\" berhasil dihapus!");
    }

    /**
     * Toggle publication status of the post.
     */
    public function toggleStatus(Post $post): RedirectResponse
    {
        $post->is_published = ! $post->is_published;
        if ($post->is_published && ! $post->published_at) {
            $post->published_at = now();
        }
        $post->save();

        $statusText = $post->is_published ? 'dipublikasikan ke website' : 'diubah menjadi draf';

        return redirect()->back()
            ->with('status', "Status artikel \"{$post->title}\" berhasil {$statusText}!");
    }
}
