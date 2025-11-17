<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RegularStatsOverview extends BaseWidget
{
    protected ?string $heading = 'Welcome';

    protected function getStats(): array
    {
        return [
            Stat::make('Welcome to Blog Page', '👋')
                ->description('You have limited access.')
                ->color('gray'),

            Stat::make('Published Posts', number_format(Post::where('is_published', true)->count()))
                ->description('Public posts')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),
        ];
    }
}
