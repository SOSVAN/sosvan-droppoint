<?php

namespace App\Filament\Resources\JobResource\Pages;

use App\Filament\Resources\JobResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;

class ListJobs extends ListRecords
{
    protected static string $resource = JobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('refresh')
                ->label('Refresh')
                ->icon('heroicon-o-arrow-path')
                ->action(function () {
                    $this->redirect($this->getUrl());
                }),
            Actions\Action::make('delete_all_jobs')
                ->label('Delete All Jobs')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Delete All Jobs')
                ->modalDescription('Are you sure you want to delete ALL jobs? This action cannot be undone.')
                ->action(function () {
                    $deletedCount = DB::table('jobs')->count();
                    DB::table('jobs')->truncate();
                    
                    Notification::make()
                        ->title("All {$deletedCount} jobs deleted successfully")
                        ->success()
                        ->send();
                }),
        ];
    }

    // No header widgets needed
}
