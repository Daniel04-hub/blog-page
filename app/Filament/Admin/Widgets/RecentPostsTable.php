<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Post;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentPostsTable extends BaseWidget
{
    protected static ?string $heading = 'Recent Posts';

    public function table(Tables\Table $table): Tables\Table
    {
        $user = auth()->user();
        $query = Post::query()->latest();

        if ($user && $user->email !== 'admin@test.com') {
            $query->where('user_id', $user->id);
        }

        return $table
            ->query($query)
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('title')->label('Title')->limit(40)->searchable(),
                TextColumn::make('user.name')->label('Author')->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('created_at')->label('Created')->since(),
                TextColumn::make('is_published')->label('Published')->badge()->formatStateUsing(fn ($state) => $state ? 'Yes' : 'No')
                    ->color(fn ($state) => $state ? 'success' : 'gray'),
            ]);
    }
}
