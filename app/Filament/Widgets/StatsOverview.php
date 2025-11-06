<?php

namespace App\Filament\Widgets;
use App\Models\Covino;
use App\Models\Cpiscicola;
use App\Models\Association;
use App\Models\Beneficiary;
use App\Models\Product;
use App\Models\Profesional;
use App\Models\Project;
use App\Models\User;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            //
        ];
    }
}
