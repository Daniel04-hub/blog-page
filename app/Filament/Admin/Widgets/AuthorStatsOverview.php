<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Comment;
use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AuthorStatsOverview extends BaseWidget
{
    protected ?string $heading = 'Your Overview';

    protected function getStats(): array
    {
        $userId = auth()->id();
        $totalPosts = Post::where('user_id', $userId)->count();
        $publishedPosts = Post::where('user_id', $userId)->where('is_published', true)->count();
        $yourComments = Comment::where('user_id', $userId)->count();
        $commentsOnYourPosts = Comment::whereIn('post_id', Post::where('user_id', $userId)->pluck('id'))->count();

        return [
            Stat::make('Your Posts', number_format($totalPosts))
                ->description('Total you created')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('primary'),

            Stat::make('Published', number_format($publishedPosts))
                ->description('Your published posts')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),

            Stat::make('Your Comments', number_format($yourComments))
                ->description('Comments you wrote')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('warning'),

            Stat::make('Comments on Your Posts', number_format($commentsOnYourPosts))
                ->description('Audience engagement')
                ->descriptionIcon('heroicon-m-bell-alert')
                ->color('info'),
        ];
    }
}
