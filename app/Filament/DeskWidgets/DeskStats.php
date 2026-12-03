<?php

namespace App\Filament\DeskWidgets;

use App\Models\EnergyConsumptionTrackerRecord;
use App\Models\EnergyConsumptionTrackerParty;
use App\Models\EnergyConsumptionTrackerCash;
use App\Models\EnergyConsumptionTrackerCrew;
use App\Models\EnergyConsumptionTrackerSupply;
use App\Models\EnergyConsumptionTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Energy Consumption Tracker', (string) EnergyConsumptionTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Energy Consumption Tracker', (string) EnergyConsumptionTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live party rows')->color('primary'),            Stat::make('Money · Brightforge', (string) EnergyConsumptionTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Oslo', (string) EnergyConsumptionTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Energy Consumption Tracker', (string) EnergyConsumptionTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Brightforge', (string) EnergyConsumptionTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NOK') . ' · live diary rows')->color('primary'),
        ];
    }
}
