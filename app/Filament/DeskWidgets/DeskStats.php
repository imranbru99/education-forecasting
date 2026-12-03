<?php

namespace App\Filament\DeskWidgets;

use App\Models\EducationForecastingRecord;
use App\Models\EducationForecastingParty;
use App\Models\EducationForecastingCash;
use App\Models\EducationForecastingCrew;
use App\Models\EducationForecastingSupply;
use App\Models\EducationForecastingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Education Forecasting', (string) EducationForecastingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Education Forecasting', (string) EducationForecastingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Sableroom', (string) EducationForecastingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Doha', (string) EducationForecastingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Education Forecasting', (string) EducationForecastingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Sableroom', (string) EducationForecastingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'QAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
