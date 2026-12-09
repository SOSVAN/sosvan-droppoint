<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\File;

class LogPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static string $view = 'filament.pages.log-page';
    protected static ?string $navigationLabel = 'System Logs';
    protected static ?string $title = 'System Logs';
    protected static ?int $navigationSort = 100;

    public ?string $logFile = 'laravel.log';

    public function mount(): void
    {
        $this->form->fill([
            'logFile' => $this->logFile,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('logFile')
                    ->label('Log File')
                    ->options($this->getLogFiles())
                    ->default('laravel.log')
                    ->reactive()
                    ->afterStateUpdated(function ($state) {
                        $this->logFile = $state;
                    }),
            ])
            ->columns(2);
    }

    protected function getLogFiles(): array
    {
        $logPath = storage_path('logs');
        
        if (!File::exists($logPath)) {
            return [];
        }
        
        $files = File::files($logPath);
        $logFiles = [];
        
        foreach ($files as $file) {
            if ($file->getExtension() === 'log') {
                $logFiles[$file->getFilename()] = $file->getFilename();
            }
        }
        
        return $logFiles;
    }

    protected function loadLogs(): void
    {
        $logPath = storage_path('logs/' . $this->logFile);
        
        if (!File::exists($logPath)) {
            $this->logs = [];
            return;
        }

        $content = File::get($logPath);
        $lines = explode("\n", $content);
        
        $logs = [];
        $currentLog = null;
        
        foreach ($lines as $line) {
            if (empty(trim($line))) {
                continue;
            }
            
            // Check if this line starts a new log entry
            if (preg_match('/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\] (\w+)\.(\w+): (.+)$/', $line, $matches)) {
                // Save previous log if exists
                if ($currentLog) {
                    $logs[] = $currentLog;
                }
                
                // Start new log entry
                $currentLog = [
                    'timestamp' => $matches[1],
                    'level' => $matches[2],
                    'channel' => $matches[3],
                    'message' => $matches[4],
                    'context' => '',
                ];
            } elseif ($currentLog && str_starts_with($line, ' ')) {
                // This is a continuation of the previous log entry
                $currentLog['message'] .= "\n" . trim($line);
            } elseif ($currentLog && str_starts_with($line, '{"')) {
                // This is context data
                $currentLog['context'] = $line;
            }
        }
        
        // Add the last log entry
        if ($currentLog) {
            $logs[] = $currentLog;
        }
        
        // Filter by level if not 'all'
        if ($this->logLevel !== 'all') {
            $logs = array_filter($logs, function ($log) {
                return $log['level'] === $this->logLevel;
            });
        }
        
        // Reverse to show newest first
        $this->logs = array_reverse($logs);
    }

    public function refreshLogs(): void
    {
        $this->loadLogs();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('clearLogs')
                ->label('Išvalyti Log Failą')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Išvalyti Log Failą')
                ->modalDescription('Ar tikrai norite išvalyti šį log failą? Šis veiksmas negrįžtamas!')
                ->modalSubmitActionLabel('Taip, išvalyti')
                ->disabled(fn () => empty($this->logFile))
                ->action(function () {
                    $this->clearLogFile();
                }),
            Action::make('downloadLog')
                ->label('Atsisiųsti log failą')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('primary')
                ->disabled(fn () => empty($this->logFile))
                ->action(function () {
                    $logPath = $this->getSelectedLogPath();

                    if (!File::exists($logPath)) {
                        Notification::make()
                            ->title('Klaida')
                            ->body("Failas '{$this->logFile}' nerastas.")
                            ->danger()
                            ->send();

                        return null;
                    }

                    return response()->download($logPath, $this->logFile);
                }),
        ];
    }

    protected function getSelectedLogPath(): string
    {
        return storage_path('logs/' . $this->logFile);
    }

    public function clearLogFile(): void
    {
        $logPath = $this->getSelectedLogPath();
        
        if (File::exists($logPath)) {
            // Išvalome failą, bet paliekame tuščią
            File::put($logPath, '');

            Notification::make()
                ->title('Log failas išvalytas')
                ->body("Failas '{$this->logFile}' sėkmingai išvalytas.")
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('Klaida')
                ->body("Failas '{$this->logFile}' nerastas.")
                ->danger()
                ->send();
        }
    }
}
