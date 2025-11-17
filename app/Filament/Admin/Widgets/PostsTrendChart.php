<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Post;
use Filament\Widgets\ChartWidget;

class PostsTrendChart extends ChartWidget
{
    protected ?string $heading = 'Posts (Last 12 Months)';

    protected function getData(): array
    {
        $user = auth()->user();
        $query = Post::query();

        // Scope authors to their own posts; admins see all
        if ($user && ! ($user->email === 'admin@test.com')) {
            // If author, filter to own
            $query->where('user_id', $user->id);
        }

        $start = now()->startOfMonth()->subMonths(11);
        $labels = [];
        $values = [];

        for ($i = 0; $i < 12; $i++) {
            $monthStart = (clone $start)->addMonths($i);
            $monthEnd = (clone $monthStart)->endOfMonth();
            $labels[] = $monthStart->format('M');
            $values[] = (clone $query)
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Posts',
                    'data' => $values,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59,130,246,0.25)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
