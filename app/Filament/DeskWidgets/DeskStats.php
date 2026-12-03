<?php

namespace App\Filament\DeskWidgets;

use App\Models\SafetyChecklistConstructionRecord;
use App\Models\SafetyChecklistConstructionParty;
use App\Models\SafetyChecklistConstructionCash;
use App\Models\SafetyChecklistConstructionCrew;
use App\Models\SafetyChecklistConstructionSupply;
use App\Models\SafetyChecklistConstructionDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Safety Checklist Construction', (string) SafetyChecklistConstructionRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Safety Checklist Construction', (string) SafetyChecklistConstructionParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live party rows')->color('primary'),            Stat::make('Money · Beaconforge', (string) SafetyChecklistConstructionCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Manila', (string) SafetyChecklistConstructionCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Safety Checklist Construction', (string) SafetyChecklistConstructionSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Beaconforge', (string) SafetyChecklistConstructionDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live diary rows')->color('primary'),
        ];
    }
}
