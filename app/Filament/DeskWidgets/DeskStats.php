<?php

namespace App\Filament\DeskWidgets;

use App\Models\HotelBookingManagerRecord;
use App\Models\HotelBookingManagerParty;
use App\Models\HotelBookingManagerCash;
use App\Models\HotelBookingManagerCrew;
use App\Models\HotelBookingManagerSupply;
use App\Models\HotelBookingManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Hotel Booking Manager', (string) HotelBookingManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Hotel Booking Manager', (string) HotelBookingManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live party rows')->color('primary'),            Stat::make('Money · Northmill', (string) HotelBookingManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sydney', (string) HotelBookingManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Hotel Booking Manager', (string) HotelBookingManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Northmill', (string) HotelBookingManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live diary rows')->color('primary'),
        ];
    }
}
