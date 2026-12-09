<?php

namespace App\Console\Commands;

use App\Models\Translation;
use Illuminate\Console\Command;

class UpdateTranslationsFromJson extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'translations:update-from-json {file : JSON failo kelias} {--mode=append : Importavimo režimas (append/update/replace)} {--skip-existing : Praleisti esamus vertimus}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Atnaujinti vertimus iš JSON failo';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = $this->argument('file');
        $mode = $this->option('mode');
        $skipExisting = $this->option('skip-existing');

        if (!file_exists($filePath)) {
            $this->error("Failas nerastas: {$filePath}");
            return 1;
        }

        $jsonContent = file_get_contents($filePath);
        $jsonData = json_decode($jsonContent, true);

        // Patikrinti ar yra ltm_translations masyvas
        if (isset($jsonData['ltm_translations'])) {
            $translations = $jsonData['ltm_translations'];
        } elseif (is_array($jsonData)) {
            $translations = $jsonData;
        } else {
            $this->error('Neteisingas JSON formatas');
            return 1;
        }

        if (!is_array($translations)) {
            $this->error('Neteisingas JSON formatas');
            return 1;
        }

        $this->info("Pradėtas vertimų importavimas...");
        $this->info("Importavimo režimas: {$mode}");
        $this->info("Praleisti esami: " . ($skipExisting ? 'Taip' : 'Ne'));

        $imported = 0;
        $updated = 0;
        $skipped = 0;

        $progressBar = $this->output->createProgressBar(count($translations));
        $progressBar->start();

        foreach ($translations as $translationData) {
            $existing = Translation::where('locale', $translationData['locale'])
                ->where('group', $translationData['group'])
                ->where('key', $translationData['key'])
                ->first();

            if ($existing) {
                if ($skipExisting) {
                    $skipped++;
                    $progressBar->advance();
                    continue;
                }

                if ($mode === 'update' || $mode === 'replace') {
                    $existing->update([
                        'value' => $translationData['value'],
                        'status' => $translationData['status'] ?? 1,
                    ]);
                    $updated++;
                }
            } else {
                if ($mode !== 'replace') {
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

            $progressBar->advance();
        }

        if ($mode === 'replace') {
            // Ištrinti visus esamus vertimus ir importuoti naujus
            Translation::truncate();
            $imported = 0;
            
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

        $progressBar->finish();
        $this->newLine();

        $this->info("Importavimas baigtas!");
        $this->info("Importuota: {$imported}");
        $this->info("Atnaujinta: {$updated}");
        $this->info("Praleista: {$skipped}");

        return 0;
    }
} 