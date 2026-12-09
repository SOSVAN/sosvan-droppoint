<?php

namespace App\Filament\Resources\FailedJobResource\Pages;

use App\Filament\Resources\FailedJobResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;

class ListFailedJobs extends ListRecords
{
    protected static string $resource = FailedJobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('refresh')
                ->label('Refresh')
                ->icon('heroicon-o-arrow-path')
                ->action(function () {
                    $this->redirect($this->getUrl());
                }),
            Actions\Action::make('delete_all_failed_jobs')
                ->label('Delete All Failed Jobs')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Delete All Failed Jobs')
                ->modalDescription('Are you sure you want to delete ALL failed jobs? This action cannot be undone.')
                ->action(function () {
                    $deletedCount = DB::table('failed_jobs')->count();
                    DB::table('failed_jobs')->truncate();
                    
                    Notification::make()
                        ->title("All {$deletedCount} failed jobs deleted successfully")
                        ->success()
                        ->send();
                }),
        ];
    }
}
