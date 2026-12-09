<?php

namespace App\Filament\Widgets;

use App\Models\Translation;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TranslationStatsWidget extends BaseWidget
{
    protected static bool $isDiscovered = false;

    protected static ?int $sort = 99;

    protected function getStats(): array
    {
        $totalTranslations = Translation::count();
        $activeTranslations = Translation::where('status', 1)->count();
        $inactiveTranslations = Translation::where('status', 0)->count();
        
        $ltTranslations = Translation::where('locale', 'lt')->count();
        $enTranslations = Translation::where('locale', 'en')->count();
        $ruTranslations = Translation::where('locale', 'ru')->count();
        
        $frontendTranslations = Translation::where('group', 'frontend')->count();
        $authTranslations = Translation::where('group', 'auth')->count();
        
        return [
            Stat::make('Iš viso vertimų', $totalTranslations)
                ->description('Visi sistemos vertimai')
                ->descriptionIcon('heroicon-m-language')
                ->color('primary'),
            
            Stat::make('Aktyvūs vertimai', $activeTranslations)
                ->description('Aktyvūs vertimai')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            
            Stat::make('Neaktyvūs vertimai', $inactiveTranslations)
                ->description('Neaktyvūs vertimai')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),
            
            Stat::make('Lietuvių kalba', $ltTranslations)
                ->description('Lietuvių kalbos vertimai')
                ->descriptionIcon('heroicon-m-flag')
                ->color('success'),
            
            Stat::make('Anglų kalba', $enTranslations)
                ->description('Anglų kalbos vertimai')
                ->descriptionIcon('heroicon-m-flag')
                ->color('info'),
            
            Stat::make('Rusų kalba', $ruTranslations)
                ->description('Rusų kalbos vertimai')
                ->descriptionIcon('heroicon-m-flag')
                ->color('warning'),
            
            Stat::make('Frontend vertimai', $frontendTranslations)
                ->description('Frontend grupės vertimai')
                ->descriptionIcon('heroicon-m-computer-desktop')
                ->color('primary'),
            
            Stat::make('Autentifikacijos vertimai', $authTranslations)
                ->description('Autentifikacijos grupės vertimai')
                ->descriptionIcon('heroicon-m-shield-check')
                ->color('warning'),
        ];
    }
} 