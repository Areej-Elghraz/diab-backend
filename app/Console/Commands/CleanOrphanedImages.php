<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CleanOrphanedImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clean-orphaned-images';
    protected $description = 'Cleans up orphaned product images from storage that are no longer in the database';

    public function handle()
    {
        $this->info('Starting orphaned images cleanup...');

        // 1. Get all images currently on disk in the product_images directory
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        $filesOnDisk = $disk->files('product_images');

        // 2. Get all images currently in the database (raw paths)
        // ProductImage has an accessor, so we pluck directly from DB to get the raw path
        $filesInDb = \Illuminate\Support\Facades\DB::table('product_images')->pluck('image')->toArray();

        // 3. Find files on disk that are NOT in the database
        $orphanedFiles = array_diff($filesOnDisk, $filesInDb);

        // 4. Only keep files older than 24 hours to prevent deleting files currently being uploaded
        $cutoff = now()->subHours(24)->timestamp;

        $oldOrphanedFiles = array_filter(
            $orphanedFiles,
            fn ($file) => $disk->lastModified($file) <= $cutoff
        );

        if (empty($oldOrphanedFiles)) {
            $this->info('No orphaned images found.');
            return;
        }

        // 5. Delete the orphaned files
        $disk->delete($oldOrphanedFiles);

        $this->info('Successfully deleted ' . count($oldOrphanedFiles) . ' orphaned images.');
    }
}
