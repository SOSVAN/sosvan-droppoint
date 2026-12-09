<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateTranslations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-translations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DB::table('ltm_translations')->truncate();

        $filePath = storage_path('ltm_translations_202406131300.json');
        if(file_exists($filePath)) {
            $fileContents = file_get_contents($filePath);
            $translations = json_decode($fileContents, true);

            foreach ($translations as $translation) {
                DB::table('ltm_translations')->insert($translation);
            }

        }
    }
}
