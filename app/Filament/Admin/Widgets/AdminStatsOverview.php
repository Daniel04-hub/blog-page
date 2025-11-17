<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends BaseWidget
{
    protected ?string $heading = 'Overview';

    protected function getStats(): array
    {
        $totalUsers = User::count();
        $totalPosts = Post::count();
        $totalComments = Comment::count();
        $publishedPosts = Post::where('is_published', true)->count();

        return [
            Stat::make('Users', number_format($totalUsers))
                ->description('All registered users')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            Stat::make('Posts', number_format($totalPosts))
                ->description('Total posts')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('primary'),

            Stat::make('Comments', number_format($totalComments))
                ->description('Total comments')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('warning'),

            Stat::make('Published', number_format($publishedPosts))
                ->description('Published posts')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('info'),
        ];
    }
}
