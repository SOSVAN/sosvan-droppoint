<?php

namespace App\Filament\Resources\TranslationResource\Pages;

use App\Filament\Resources\TranslationResource;
use App\Models\Translation;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;

class ListTranslations extends ListRecords
{
    protected static string $resource = TranslationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Pridėti vertimą')
                ->modalHeading('Pridėti naują vertimą')
                ->modalDescription('Sukurkite naują vertimą sistemoje')
                ->modalSubmitActionLabel('Pridėti')
                ->modalCancelActionLabel('Atšaukti'),
            
            Actions\Action::make('quick_add')
                ->label('Greitas pridėjimas')
                ->icon('heroicon-o-plus-circle')
                ->modalHeading('Greitas vertimų pridėjimas')
                ->modalDescription('Pridėkite kelis vertimus iš karto')
                ->form([
                    Section::make('Vertimo informacija')
                        ->schema([
                            Select::make('locale')
                                ->options([
                                    'lt' => 'Lietuvių',
                                    'en' => 'English',
                                    'ru' => 'Русский',
                                ])
                                ->required()
                                ->label('Kalba'),
                            
                            Select::make('group')
                                ->options([
                                    'frontend' => 'Frontend',
                                    'auth' => 'Autentifikacija',
                                    'validation' => 'Validacija',
                                    'passwords' => 'Slaptažodžiai',
                                    'pagination' => 'Puslapiavimas',
                                ])
                                ->required()
                                ->label('Grupė'),
                        ])
                        ->columns(2),
                    
                    Section::make('Vertimai')
                        ->schema([
                            Textarea::make('translations_text')
                                ->label('Vertimai (vienas eilutėje)')
                                ->placeholder("login=Prisijungti\nregister=Registruotis\nlogout=Atsijungti")
                                ->required()
                                ->helperText('Formatas: raktas=vertimas, po vieną eilutėje')
                                ->rows(10),
                        ])
                ])
                ->action(function (array $data): void {
                    $lines = explode("\n", $data['translations_text']);
                    $added = 0;
                    $skipped = 0;
                    
                    foreach ($lines as $line) {
                        $line = trim($line);
                        if (empty($line)) continue;
                        
                        $parts = explode('=', $line, 2);
                        if (count($parts) !== 2) continue;
                        
                        $key = trim($parts[0]);
                        $value = trim($parts[1]);
                        
                        if (empty($key) || empty($value)) continue;
                        
                        // Patikrinti ar jau egzistuoja
                        $existing = Translation::where('locale', $data['locale'])
                            ->where('group', $data['group'])
                            ->where('key', $key)
                            ->first();
                        
                        if ($existing) {
                            $skipped++;
                            continue;
                        }
                        
                        Translation::create([
                            'locale' => $data['locale'],
                            'group' => $data['group'],
                            'key' => $key,
                            'value' => $value,
                            'status' => 1,
                        ]);
                        
                        $added++;
                    }
                    
                    Notification::make()
                        ->title('Greitas pridėjimas sėkmingas')
                        ->body("Pridėta: {$added}, Praleista: {$skipped}")
                        ->success()
                        ->send();
                }),
            
            Actions\Action::make('import')
                ->label('Importuoti vertimus')
                ->icon('heroicon-o-arrow-up-tray')
                ->form([
                    Section::make('Importavimo nustatymai')
                        ->schema([
                            FileUpload::make('file')
                                ->label('JSON failas')
                                ->acceptedFileTypes(['application/json'])
                                ->required()
                                ->helperText('Pasirinkite JSON failą su vertimais'),
                            
                            Select::make('import_mode')
                                ->label('Importavimo režimas')
                                ->options([
                                    'append' => 'Pridėti naujus',
                                    'update' => 'Atnaujinti esamus',
                                    'replace' => 'Pakeisti visus',
                                ])
                                ->default('append')
                                ->required()
                                ->helperText('Kaip importuoti vertimus'),
                            
                            Toggle::make('skip_existing')
                                ->label('Praleisti esamus')
                                ->default(true)
                                ->helperText('Praleisti vertimus, kurie jau egzistuoja'),
                        ])
                        ->columns(1)
                ])
                ->action(function (array $data): void {
                    try {
                        $filePath = $data['file'];
                        $importMode = $data['import_mode'];
                        $skipExisting = $data['skip_existing'];
                        
                        $jsonContent = file_get_contents(storage_path('app/public/' . $filePath));
                        $jsonData = json_decode($jsonContent, true);
                        
                        // Patikrinti ar yra ltm_translations masyvas
                        if (isset($jsonData['ltm_translations'])) {
                            $translations = $jsonData['ltm_translations'];
                        } elseif (is_array($jsonData)) {
                            $translations = $jsonData;
                        } else {
                            throw new \Exception('Neteisingas JSON formatas');
                        }
                        
                        if (!is_array($translations)) {
                            throw new \Exception('Neteisingas JSON formatas');
                        }
                        
                        $imported = 0;
                        $updated = 0;
                        $skipped = 0;
                        
                        foreach ($translations as $translationData) {
                            $existing = Translation::where('locale', $translationData['locale'])
                                ->where('group', $translationData['group'])
                                ->where('key', $translationData['key'])
                                ->first();
                            
                            if ($existing) {
                                if ($skipExisting) {
                                    $skipped++;
                                    continue;
                                }
                                
                                if ($importMode === 'update' || $importMode === 'replace') {
                                    $existing->update([
                                        'value' => $translationData['value'],
                                        'status' => $translationData['status'] ?? 1,
                                    ]);
                                    $updated++;
                                }
                            } else {
                                if ($importMode !== 'replace') {
                                    Translation::create([
                                        'locale' => $translationData['locale'],
                                        'group' => $translationData['group'],
                                        'key' => $translationData['key'],
                                        'value' => $translationData['value'],
                                        'status' => $translationData['status'] ?? 1,
                                    ]);
                                    $imported++;
                                }
                            }
                        }
                        
                        if ($importMode === 'replace') {
                            // Ištrinti visus esamus vertimus ir importuoti naujus
                            Translation::truncate();
                            foreach ($translations as $translationData) {
                                Translation::create([
                                    'locale' => $translationData['locale'],
                                    'group' => $translationData['group'],
                                    'key' => $translationData['key'],
                                    'value' => $translationData['value'],
                                    'status' => $translationData['status'] ?? 1,
                                ]);
                                $imported++;
                            }
                        }
                        
                        // Ištrinti failą
                        unlink(storage_path('app/public/' . $filePath));
                        
                        Notification::make()
                            ->title('Importavimas sėkmingas')
                            ->body("Importuota: {$imported}, Atnaujinta: {$updated}, Praleista: {$skipped}")
                            ->success()
                            ->send();
                            
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Importavimo klaida')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            // Import from lang/*/frontend.php files (LT/EN/RU) in one click
            Actions\Action::make('import_from_lang_files')
                ->label('Importuoti iš kalbos failų (frontend.php)')
                ->icon('heroicon-o-arrow-down-tray')
                ->requiresConfirmation()
                ->modalHeading('Importuoti iš kalbos failų')
                ->modalDescription('Bus perskaityti raktažodžiai iš lang/lt|en|ru/frontend.php ir sukurti/atnaujinti vertimai visoms kalboms grupėje "frontend".')
                ->modalSubmitActionLabel('Importuoti')
                ->action(function (): void {
                    try {
                        $locales = ['lt', 'en', 'ru'];
                        $group = 'frontend';

                        $langData = [];
                        foreach ($locales as $locale) {
                            $file = base_path("lang/{$locale}/frontend.php");
                            $langData[$locale] = file_exists($file) ? include $file : [];
                            if (!is_array($langData[$locale])) {
                                $langData[$locale] = [];
                            }
                        }

                        // Use LT keys as the source of truth
                        $keys = array_keys($langData['lt']);
                        $created = 0;
                        $updated = 0;

                        foreach ($keys as $key) {
                            foreach ($locales as $locale) {
                                $value = $langData[$locale][$key] ?? '';

                                $existing = Translation::where('locale', $locale)
                                    ->where('group', $group)
                                    ->where('key', $key)
                                    ->first();

                                if ($existing) {
                                    // Update to match file value
                                    $existing->update([
                                        'value' => $value,
                                        'status' => 1,
                                    ]);
                                    $updated++;
                                } else {
                                    Translation::create([
                                        'locale' => $locale,
                                        'group' => $group,
                                        'key' => $key,
                                        'value' => $value,
                                        'status' => 1,
                                    ]);
                                    $created++;
                                }
                            }
                        }

                        Notification::make()
                            ->title('Importas iš failų sėkmingas')
                            ->body("Sukurta: {$created}, Atnaujinta: {$updated}")
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Importavimo klaida')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
} 