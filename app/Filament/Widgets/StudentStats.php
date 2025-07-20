<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Student;
use App\Models\Classroom;

class StudentStats extends BaseWidget
{
    protected function getStats(): array
    {
         return Classroom::all()->map(function ($classroom) {
            return Stat::make("الصف: {$classroom->name}", $classroom->students()->count())
                ->description("عدد الطلاب في {$classroom->name}")
                ->color('info');
        })->toArray();
    }
}
