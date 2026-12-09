<?php

namespace App\Console\Commands;

use App\Models\Translation;
use Illuminate\Console\Command;

class ExportTranslations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'translations:export {file : Išvesties failo kelias} {--locale= : Filtruoti pagal kalbą} {--group= : Filtruoti pagal grupę} {--status= : Filtruoti pagal statusą}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Eksportuoti vertimus į JSON failą';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = $this->argument('file');
        $locale = $this->option('locale');
        $group = $this->option('group');
        $status = $this->option('status');

        $query = Translation::query();

        if ($locale) {
            $query->where('locale', $locale);
            $this->info("Filtruojama pagal kalbą: {$locale}");
        }

        if ($group) {
            $query->where('group', $group);
            $this->info("Filtruojama pagal grupę: {$group}");
        }

        if ($status !== null) {
            $query->where('status', $status);
            $this->info("Filtruojama pagal statusą: " . ($status ? 'Aktyvus' : 'Neaktyvus'));
        }

        $translations = $query->get();

        if ($translations->isEmpty()) {
            $this->warn('Nerasta vertimų pagal nurodytus filtrus');
            return 1;
        }

        $this->info("Rasta {$translations->count()} vertimų");

        $exportData = $translations->map(function ($translation) {
            return [
                'id' => $translation->id,
                'status' => $translation->status,
                'locale' => $translation->locale,
                'group' => $translation->group,
                'key' => $translation->key,
                'value' => $translation->value,
                'created_at' => $translation->created_at,
                'updated_at' => $translation->updated_at,
            ];
        })->toArray();

        $jsonContent = json_encode($exportData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        if (file_put_contents($filePath, $jsonContent) === false) {
            $this->error("Nepavyko įrašyti failo: {$filePath}");
            return 1;
        }

        $this->info("Vertimai sėkmingai eksportuoti į: {$filePath}");
        $this->info("Failo dydis: " . number_format(filesize($filePath)) . " baitų");

        return 0;
    }
} 