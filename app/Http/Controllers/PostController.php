<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::query()
            ->where('is_published', true)
            ->latest('published_at')
            ->with(['author:id,name'])
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function show(Post $post)
    {
        abort_unless($post->is_published, 404);

        $post->load(['author:id,name', 'comments' => function ($q) {
            $q->where('approved', true)->latest()->with('user:id,name');
        }]);

        return view('posts.show', compact('post'));
    }
}
