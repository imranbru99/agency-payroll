<?php

namespace App\Filament\DeskWidgets;

use App\Models\AgencyPayrollRecord;
use App\Models\AgencyPayrollParty;
use App\Models\AgencyPayrollCash;
use App\Models\AgencyPayrollCrew;
use App\Models\AgencyPayrollSupply;
use App\Models\AgencyPayrollDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Agency Payroll', (string) AgencyPayrollRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Agency Payroll', (string) AgencyPayrollParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Summitfield', (string) AgencyPayrollCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Paris', (string) AgencyPayrollCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Agency Payroll', (string) AgencyPayrollSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Summitfield', (string) AgencyPayrollDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
