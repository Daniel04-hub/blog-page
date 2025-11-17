<?php

namespace App\Observers;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class PostObserver
{
    public function creating(Post $post): void
    {
        if ($userId = Auth::id()) {
            $post->created_by = $userId; // set audit creator
        }
    }

    public function updating(Post $post): void
    {
        if ($userId = Auth::id()) {
            $post->updated_by = $userId; // set audit updater
        }
    }

    public function deleting(Post $post): void
    {
        if ($userId = Auth::id()) {
            $post->deleted_by = $userId;
            // Persist deleted_by before the delete is executed; quiet to avoid re-triggering events
            $post->saveQuietly();
        }
    }
}
