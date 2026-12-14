<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Helpers\SitemapHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogPostController extends Controller
{
    public function index()
    {
        $posts = BlogPost::with('author')->orderBy('created_at', 'desc')->get();
        return view('admin.blog.index', compact('posts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:2048',
        ]);

        try {
            $imagePath = null;
            if ($request->hasFile('featured_image')) {
                $imagePath = $request->file('featured_image')->store('blog', 'public');
            }

            BlogPost::create([
                'user_id' => auth()->id(),
                'title' => $request->title,
                'excerpt' => $request->excerpt,
                'content' => $request->content,
                'featured_image' => $imagePath,
                'is_published' => false, // Defaults to draft
            ]);

            return response()->json(['success' => true, 'message' => 'Draft created successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, BlogPost $blog)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:2048',
        ]);

        try {
            $imagePath = $blog->featured_image;
            if ($request->hasFile('featured_image')) {
                if ($blog->featured_image) Storage::disk('public')->delete($blog->featured_image);
                $imagePath = $request->file('featured_image')->store('blog', 'public');
            }

            $blog->update([
                'title' => $request->title,
                'slug' => Str::slug($request->title), // Update slug if title changes
                'excerpt' => $request->excerpt,
                'content' => $request->content,
                'featured_image' => $imagePath,
            ]);

            // Update sitemap if it's already published
            if ($blog->is_published) {
                SitemapHelper::generate();
            }

            return response()->json(['success' => true, 'message' => 'Post updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function togglePublish(BlogPost $blog)
    {
        try {
            $newStatus = !$blog->is_published;
            
            $blog->update([
                'is_published' => $newStatus,
                'published_at' => $newStatus ? now() : null,
            ]);

            // Regenerate Sitemap
            SitemapHelper::generate();

            $message = $newStatus ? 'Post published and sitemap updated!' : 'Post unpublished and sitemap updated.';
            return response()->json(['success' => true, 'message' => $message]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to update status'], 500);
        }
    }

    public function destroy(BlogPost $blog)
    {
        try {
            if ($blog->featured_image) {
                Storage::disk('public')->delete($blog->featured_image);
            }
            $blog->delete();

            // Regenerate Sitemap
            SitemapHelper::generate();

            return response()->json(['success' => true, 'message' => 'Post deleted and sitemap updated.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete post'], 500);
        }
    }
}