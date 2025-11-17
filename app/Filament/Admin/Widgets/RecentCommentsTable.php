<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Comment;
use App\Models\Post;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentCommentsTable extends BaseWidget
{
    protected static ?string $heading = 'Recent Comments';

    public function table(Tables\Table $table): Tables\Table
    {
        $user = auth()->user();
        $query = Comment::query()->latest();

        if ($user && $user->email !== 'admin@test.com') {
            $postIds = Post::where('user_id', $user->id)->pluck('id');
            $query->whereIn('post_id', $postIds);
        }

        return $table
            ->query($query)
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('user.name')->label('User')->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('post.title')->label('Post')->limit(40),
                TextColumn::make('content')->label('Content')->limit(50),
                TextColumn::make('created_at')->label('Created')->since(),
            ]);
    }
}
