<?php

namespace App\Filament\DeskWidgets;

use App\Models\RoutePlannerWholesaleRecord;
use App\Models\RoutePlannerWholesaleParty;
use App\Models\RoutePlannerWholesaleCash;
use App\Models\RoutePlannerWholesaleCrew;
use App\Models\RoutePlannerWholesaleSupply;
use App\Models\RoutePlannerWholesaleDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Route Planner Wholesale', (string) RoutePlannerWholesaleRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Route Planner Wholesale', (string) RoutePlannerWholesaleParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live party rows')->color('primary'),            Stat::make('Money · Cleardock', (string) RoutePlannerWholesaleCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Bangkok', (string) RoutePlannerWholesaleCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Route Planner Wholesale', (string) RoutePlannerWholesaleSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Cleardock', (string) RoutePlannerWholesaleDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live diary rows')->color('primary'),
        ];
    }
}
