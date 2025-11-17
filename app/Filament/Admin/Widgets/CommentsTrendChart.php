<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Comment;
use App\Models\Post;
use Filament\Widgets\ChartWidget;

class CommentsTrendChart extends ChartWidget
{
    protected ?string $heading = 'Comments (Last 7 Days)';

    protected function getData(): array
    {
        $user = auth()->user();
        $query = Comment::query();

        // For authors, only comments on their posts
        if ($user && $user->email !== 'admin@test.com') {
            $postIds = Post::where('user_id', $user->id)->pluck('id');
            $query->whereIn('post_id', $postIds);
        }

        $labels = [];
        $values = [];
        $start = now()->startOfDay()->subDays(6);
        for ($i = 0; $i < 7; $i++) {
            $dayStart = (clone $start)->addDays($i);
            $dayEnd = (clone $dayStart)->endOfDay();
            $labels[] = $dayStart->format('D');
            $values[] = (clone $query)
                ->whereBetween('created_at', [$dayStart, $dayEnd])
                ->count();
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Comments',
                    'data' => $values,
                    'backgroundColor' => '#22c55e',
                    'borderColor' => '#16a34a',
                    'borderWidth' => 1,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
