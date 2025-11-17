<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $comment = new Comment([
            'content' => $validated['content'],
            'approved' => false, // require approval by default
        ]);

        $comment->user()->associate($request->user());
        $comment->post()->associate($post);
        $comment->save();

        return back()->with('status', 'Comment submitted for approval.');
    }
}
