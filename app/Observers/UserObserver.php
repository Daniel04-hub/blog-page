<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserObserver
{
    public function creating(User $user): void
    {
        if ($userId = Auth::id()) {
            $user->created_by = $userId;
        }
    }

    public function updating(User $user): void
    {
        if ($userId = Auth::id()) {
            $user->updated_by = $userId;
        }
    }

    public function deleting(User $user): void
    {
        if ($userId = Auth::id()) {
            $user->deleted_by = $userId;
            // Persist deleted_by before the delete is executed; quiet to avoid re-triggering events
            $user->saveQuietly();
        }
    }
}
