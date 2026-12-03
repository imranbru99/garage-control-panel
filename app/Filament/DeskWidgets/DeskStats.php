<?php

namespace App\Filament\DeskWidgets;

use App\Models\GarageControlPanelRecord;
use App\Models\GarageControlPanelParty;
use App\Models\GarageControlPanelCash;
use App\Models\GarageControlPanelCrew;
use App\Models\GarageControlPanelSupply;
use App\Models\GarageControlPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Garage Control Panel', (string) GarageControlPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Garage Control Panel', (string) GarageControlPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live party rows')->color('primary'),            Stat::make('Money · Fieldbarn', (string) GarageControlPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Oslo', (string) GarageControlPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Garage Control Panel', (string) GarageControlPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fieldbarn', (string) GarageControlPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live diary rows')->color('primary'),
        ];
    }
}
