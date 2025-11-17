<?php

namespace App\Observers;

use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class CommentObserver
{
    public function creating(Comment $comment): void
    {
        if ($userId = Auth::id()) {
            $comment->created_by = $userId;
        }
    }

    public function updating(Comment $comment): void
    {
        if ($userId = Auth::id()) {
            $comment->updated_by = $userId;
        }
    }

    public function deleting(Comment $comment): void
    {
        if ($userId = Auth::id()) {
            $comment->deleted_by = $userId;
            // Persist deleted_by before the delete is executed; quiet to avoid re-triggering events
            $comment->saveQuietly();
        }
    }
}
