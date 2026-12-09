<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use App\Filament\Resources\FailedJobResource\Pages;

class FailedJobResource extends Resource
{
    protected static ?string $model = \App\Models\FailedJob::class;

    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';

    protected static ?string $navigationLabel = 'Failed Jobs';

    protected static ?string $modelLabel = 'Failed Job';

    protected static ?string $pluralModelLabel = 'Failed Jobs';

    protected static ?string $navigationGroup = 'Nustatymai';

    protected static ?int $navigationSort = 11;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Failed jobs are read-only, no form needed
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('uuid')
                    ->label('UUID')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('connection')
                    ->label('Connection')
                    ->sortable(),
                Tables\Columns\TextColumn::make('queue')
                    ->label('Queue')
                    ->sortable(),
                Tables\Columns\TextColumn::make('failed_at')
                    ->label('Failed At')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('payload')
                    ->label('Job Class')
                    ->formatStateUsing(function ($state) {
                        $payload = json_decode($state, true);
                        return $payload['displayName'] ?? 'Unknown';
                    })
                    ->limit(50),
                Tables\Columns\TextColumn::make('exception')
                    ->label('Exception')
                    ->limit(100)
                    ->tooltip(function ($record) {
                        return $record->exception;
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('queue')
                    ->options(function () {
                        return DB::table('failed_jobs')
                            ->select('queue')
                            ->distinct()
                            ->pluck('queue', 'queue')
                            ->toArray();
                    }),
                Tables\Filters\SelectFilter::make('connection')
                    ->options(function () {
                        return DB::table('failed_jobs')
                            ->select('connection')
                            ->distinct()
                            ->pluck('connection', 'connection')
                            ->toArray();
                    }),
            ])
            ->actions([
                Action::make('retry')
                    ->label('Retry')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->action(function ($record) {
                        // Move job back to jobs table
                        $payload = json_decode($record->payload, true);
                        $queue = $record->queue;
                        $connection = $record->connection;
                        
                        DB::table('jobs')->insert([
                            'queue' => $queue,
                            'payload' => $record->payload,
                            'attempts' => 0,
                            'reserved_at' => null,
                            'available_at' => now()->timestamp,
                            'created_at' => now()->timestamp,
                        ]);
                        
                        // Delete from failed_jobs
                        DB::table('failed_jobs')->where('id', $record->id)->delete();
                        
                        Notification::make()
                            ->title('Job retried successfully')
                            ->success()
                            ->send();
                    }),
                Action::make('delete')
                    ->label('Delete')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        DB::table('failed_jobs')->where('id', $record->id)->delete();
                        
                        Notification::make()
                            ->title('Failed job deleted successfully')
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Delete Selected')
                        ->action(function ($records) {
                            $ids = $records->pluck('id')->toArray();
                            DB::table('failed_jobs')->whereIn('id', $ids)->delete();
                            
                            Notification::make()
                                ->title('Selected failed jobs deleted successfully')
                                ->success()
                                ->send();
                        }),
                    Action::make('retry_all')
                        ->label('Retry All')
                        ->icon('heroicon-o-arrow-path')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->modalHeading('Retry All Failed Jobs')
                        ->modalDescription('Are you sure you want to retry ALL failed jobs?')
                        ->action(function () {
                            $failedJobs = DB::table('failed_jobs')->get();
                            
                            foreach ($failedJobs as $job) {
                                DB::table('jobs')->insert([
                                    'queue' => $job->queue,
                                    'payload' => $job->payload,
                                    'attempts' => 0,
                                    'reserved_at' => null,
                                    'available_at' => now()->timestamp,
                                    'created_at' => now()->timestamp,
                                ]);
                            }
                            
                            DB::table('failed_jobs')->truncate();
                            
                            Notification::make()
                                ->title("All {$failedJobs->count()} failed jobs retried successfully")
                                ->success()
                                ->send();
                        }),
                    Action::make('delete_all_failed')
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
                ]),
            ])
            ->defaultSort('failed_at', 'desc')
            ->poll('10s'); // Auto-refresh every 10 seconds
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFailedJobs::route('/'),
        ];
    }
}
