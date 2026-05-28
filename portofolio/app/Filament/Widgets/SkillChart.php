<?php

namespace App\Filament\Widgets;

use App\Models\Skill;
use Filament\Widgets\ChartWidget;

class SkillChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Total Kemampuan';
    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $total = Skill::count();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Kemampuan',
                    'data' => [$total],
                    'backgroundColor' => ['rgba(54, 162, 235, 0.2)'],
                    'borderColor' => ['rgba(54, 162, 235, 1)'],
                    'borderWidth' => 1,
                ],
            ],
            'labels' => ['Skills'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
