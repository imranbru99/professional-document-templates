<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalDocumentTemplatesRecord;
use App\Models\ProfessionalDocumentTemplatesParty;
use App\Models\ProfessionalDocumentTemplatesCash;
use App\Models\ProfessionalDocumentTemplatesCrew;
use App\Models\ProfessionalDocumentTemplatesSupply;
use App\Models\ProfessionalDocumentTemplatesDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Document Templates', (string) ProfessionalDocumentTemplatesRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Document Templates', (string) ProfessionalDocumentTemplatesParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live party rows')->color('primary'),            Stat::make('Money · Beaconfield', (string) ProfessionalDocumentTemplatesCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Addis Ababa', (string) ProfessionalDocumentTemplatesCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Document Templates', (string) ProfessionalDocumentTemplatesSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Beaconfield', (string) ProfessionalDocumentTemplatesDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live diary rows')->color('primary'),
        ];
    }
}
