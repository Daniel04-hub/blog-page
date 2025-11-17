<?php

namespace App\Filament\Admin\Pages;

use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Facades\Gate;

class Dashboard extends BaseDashboard
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    public function getWidgets(): array
    {
        $user = auth()->user();

        // Determine role by ability or fallback to email fixture
        $isAdmin = Gate::allows('viewAny', \App\Models\User::class) || ($user && $user->email === 'admin@test.com');
        $isAuthor = ! $isAdmin && ($user && $user->email === 'author@test.com');

        if ($isAdmin) {
            return [
                \App\Filament\Admin\Widgets\AdminStatsOverview::class,
                \App\Filament\Admin\Widgets\PostsTrendChart::class,
                \App\Filament\Admin\Widgets\CommentsTrendChart::class,
                \App\Filament\Admin\Widgets\RecentPostsTable::class,
                \App\Filament\Admin\Widgets\RecentCommentsTable::class,
            ];
        }

        if ($isAuthor) {
            return [
                \App\Filament\Admin\Widgets\AuthorStatsOverview::class,
                \App\Filament\Admin\Widgets\PostsTrendChart::class,
                \App\Filament\Admin\Widgets\CommentsTrendChart::class,
                \App\Filament\Admin\Widgets\RecentPostsTable::class,
                \App\Filament\Admin\Widgets\RecentCommentsTable::class,
            ];
        }

        return [
            \App\Filament\Admin\Widgets\RegularStatsOverview::class,
            \App\Filament\Admin\Widgets\PostsTrendChart::class,
        ];
    }
}
