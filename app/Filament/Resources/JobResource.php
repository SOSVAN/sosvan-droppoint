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
use App\Filament\Resources\JobResource\Pages;

class JobResource extends Resource
{
    protected static ?string $model = \App\Models\Job::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Jobs';

    protected static ?string $modelLabel = 'Job';

    protected static ?string $pluralModelLabel = 'Jobs';

    protected static ?string $navigationGroup = 'Sistemos valdymas';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Jobs are read-only, no form needed
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('queue')
                    ->label('Queue')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('attempts')
                    ->label('Attempts')
                    ->sortable(),
                Tables\Columns\TextColumn::make('reserved_at')
                    ->label('Reserved At')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('available_at')
                    ->label('Available At')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('payload')
                    ->label('Job Class')
                    ->formatStateUsing(function ($state) {
                        $payload = json_decode($state, true);
                        return $payload['displayName'] ?? 'Unknown';
                    })
                    ->limit(50),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('queue')
                    ->options(function () {
                        return DB::table('jobs')
                            ->select('queue')
                            ->distinct()
                            ->pluck('queue', 'queue')
                            ->toArray();
                    }),
            ])
            ->actions([
                Action::make('delete')
                    ->label('Delete')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        DB::table('jobs')->where('id', $record->id)->delete();
                        
                        Notification::make()
                            ->title('Job deleted successfully')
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
                            DB::table('jobs')->whereIn('id', $ids)->delete();
                            
                            Notification::make()
                                ->title('Selected jobs deleted successfully')
                                ->success()
                                ->send();
                        }),
                    Action::make('delete_all')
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
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->poll('5s'); // Auto-refresh every 5 seconds
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJobs::route('/'),
        ];
    }
}
