<?php

namespace App\Http\Controllers;

use App\Models\User;

class AuthorController extends Controller
{
    public function show(User $user)
    {
        $posts = $user->posts()->where('is_published', true)->latest('published_at')->paginate(10);

        return view('authors.show', compact('user', 'posts'));
    }
}
