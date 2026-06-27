<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Support\SitemapGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::with(['category', 'author'])->latest()->paginate(15);
        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        $categories = BlogCategory::all();
        $tags = BlogTag::all();
        return view('admin.blog.form', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:blog_posts,slug',
            'body'             => 'required|string',
            'category_id'      => 'nullable|exists:blog_categories,id',
            'featured_image'   => 'nullable|image|max:2048',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'published_at'     => 'nullable|date',
            'tags'             => 'nullable|array',
            'tags.*'           => 'exists:blog_tags,id',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['author_id'] = auth()->id();
        $data['is_published'] = $request->has('is_published');
        
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('blog', 'public');
        }

        $post = BlogPost::create($data);
        
        $post->tags()->sync($data['tags'] ?? []);
        SitemapGenerator::generate();

        return redirect()->route('admin.blog.index')->with('success', 'Post created successfully.');
    }

    public function edit(BlogPost $blog)
    {
        $post = $blog;
        $categories = BlogCategory::all();
        $tags = BlogTag::all();
        return view('admin.blog.form', compact('post', 'categories', 'tags'));
    }

    public function update(Request $request, BlogPost $blog)
    {
        $post = $blog;
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:blog_posts,slug,' . $post->id,
            'body'             => 'required|string',
            'category_id'      => 'nullable|exists:blog_categories,id',
            'featured_image'   => 'nullable|image|max:2048',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'published_at'     => 'nullable|date',
            'tags'             => 'nullable|array',
            'tags.*'           => 'exists:blog_tags,id',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_published'] = $request->has('is_published');

        if ($request->hasFile('featured_image')) {
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')->store('blog', 'public');
        }

        $post->update($data);
        
        $post->tags()->sync($data['tags'] ?? []);
        SitemapGenerator::generate();

        return redirect()->route('admin.blog.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(BlogPost $blog)
    {
        $post = $blog;
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }
        $post->tags()->detach();
        $post->delete();
        SitemapGenerator::generate();

        return redirect()->route('admin.blog.index')->with('success', 'Post deleted successfully.');
    }
}
