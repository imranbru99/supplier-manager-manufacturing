<?php

namespace App\Filament\DeskWidgets;

use App\Models\SupplierManagerManufacturingRecord;
use App\Models\SupplierManagerManufacturingParty;
use App\Models\SupplierManagerManufacturingCash;
use App\Models\SupplierManagerManufacturingCrew;
use App\Models\SupplierManagerManufacturingSupply;
use App\Models\SupplierManagerManufacturingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Supplier Manager Manufacturing', (string) SupplierManagerManufacturingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Supplier Manager Manufacturing', (string) SupplierManagerManufacturingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Velvethouse', (string) SupplierManagerManufacturingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Riyadh', (string) SupplierManagerManufacturingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Supplier Manager Manufacturing', (string) SupplierManagerManufacturingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Velvethouse', (string) SupplierManagerManufacturingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
