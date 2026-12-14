<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->paginate(6);

        $recentPosts = BlogPost::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->take(4)
            ->get();

        return view('blog.index', compact('posts', 'recentPosts'));
    }

    public function show($slug)
    {
        $post = BlogPost::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Increment views once per session per post
        $viewed = session()->get('viewed_posts', []);
        if (!in_array($post->id, $viewed)) {
            $post->increment('views');
            $viewed[] = $post->id;
            session()->put('viewed_posts', $viewed);
        }

        $relatedPosts = BlogPost::where('is_published', true)
            ->where('id', '!=', $post->id)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('blog.show', compact('post', 'relatedPosts'));
    }
}