<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with('category')->latest();

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhere('author', 'like', "%{$term}%");
            });
        }

        $blogs = $query->paginate(15)->withQueryString();

        return view('dashboard.blog.blogs', compact('blogs'));
    }

    public function indexMainPage(Request $request)
    {
        $query = Blog::with('category')->latest();

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$term}%"));
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $blogs = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('blog.blogs', compact('blogs', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('dashboard.blog.create-blog', compact('categories'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:blogs,slug|max:255',
            'author' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image')->store('blogs', 'public');
        }

        $validatedData['description'] = strip_tags((string) $request->description);

        Blog::create($validatedData);

        return redirect('/dashboard/blogs')->with('success', 'Blog created successfully!');
    }

    public function show(Blog $blog)
    {
        $blog->load('category');
        return view('dashboard.blog.detail-blog', compact('blog'));
    }

    public function showDetails($id)
    {
        $blog = Blog::with('category')->findOrFail($id);
        $relatedBlogs = Blog::with('category')
            ->where('id', '!=', $blog->id)
            ->where('category_id', $blog->category_id)
            ->latest()
            ->take(3)
            ->get();

        return view('blog.blog', compact('blog', 'relatedBlogs'));
    }

    public function edit(Blog $blog)
    {
        $categories = Category::orderBy('name')->get();
        return view('dashboard.blog.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blogs,slug,' . $blog->id,
            'author' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        if ($request->hasFile('image')) {
            if ($blog->image && Storage::disk('public')->exists($blog->image)) {
                Storage::disk('public')->delete($blog->image);
            }
            $validated['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'author' => $validated['author'],
            'description' => strip_tags((string) ($validated['description'] ?? '')),
            'category_id' => $validated['category_id'],
            'image' => $validated['image'] ?? $blog->image,
        ]);

        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully!');
    }

    public function destroy(Blog $blog)
    {
        if ($blog->image && Storage::disk('public')->exists($blog->image)) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect('/dashboard/blogs')->with('success', 'Blog deleted successfully!');
    }

    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(Blog::class, 'slug', (string) $request->title);
        return response()->json(['slug' => $slug]);
    }
}
