<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\File;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class FixImageFilenames extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:image-filenames {--dry-run : Show what would be changed without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix image filenames in database to match actual files in storage';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        
        if ($dryRun) {
            $this->info('DRY RUN MODE - No changes will be made');
        }

        $this->info('Starting image filename fix process...');

        // Get all files related to orders
        $files = File::where('model_type', 'App\Models\Order')->get();

        $fixedCount = 0;
        $skippedCount = 0;
        $errorCount = 0;

        foreach ($files as $file) {
            try {
                $order = Order::find($file->model_id);
                if (!$order) {
                    $this->warn("Order not found for file ID: {$file->id}");
                    $errorCount++;
                    continue;
                }

                $storedFilenames = json_decode($file->images, true);
                if (!is_array($storedFilenames)) {
                    $storedFilenames = [$storedFilenames];
                }

                $actualFiles = [];
                $orderPath = "order/{$order->id}";

                // Get actual files in storage for this order
                if (Storage::disk('public')->exists($orderPath)) {
                    $actualFiles = Storage::disk('public')->files($orderPath);
                }

                if (empty($actualFiles)) {
                    $this->warn("No files found in storage for order {$order->id}");
                    $errorCount++;
                    continue;
                }

                // Extract just the filename from the full path
                $actualFilenames = array_map(function($filePath) {
                    return basename($filePath);
                }, $actualFiles);

                // Check if stored filenames match actual filenames
                $mismatch = false;
                foreach ($storedFilenames as $storedFilename) {
                    if (!in_array($storedFilename, $actualFilenames)) {
                        $mismatch = true;
                        break;
                    }
                }

                if ($mismatch) {
                    $this->info("Order {$order->id}:");
                    $this->line("  Stored: " . implode(', ', $storedFilenames));
                    $this->line("  Actual: " . implode(', ', $actualFilenames));

                    if (!$dryRun) {
                        // Update with actual filenames
                        $file->images = json_encode($actualFilenames);
                        $file->save();
                        
                        $this->info("  ✅ Fixed!");
                        Log::info("Fixed image filenames for order {$order->id}", [
                            'old_filenames' => $storedFilenames,
                            'new_filenames' => $actualFilenames
                        ]);
                    } else {
                        $this->info("  🔍 Would be fixed");
                    }
                    
                    $fixedCount++;
                } else {
                    $skippedCount++;
                }

            } catch (\Exception $e) {
                $this->error("Error processing file ID {$file->id}: " . $e->getMessage());
                $errorCount++;
            }
        }

        $this->info("\n📊 Summary:");
        $this->info("Fixed: {$fixedCount}");
        $this->info("Skipped (already correct): {$skippedCount}");
        $this->info("Errors: {$errorCount}");

        if ($dryRun) {
            $this->info("\n🔄 Run without --dry-run to apply changes");
        }

        return 0;
    }
}
