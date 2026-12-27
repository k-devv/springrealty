<?php

namespace App\Console\Commands;

use App\Models\Development;
use App\Models\PropertyImage;
use App\Support\ImageStore;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class AuditImages extends Command
{
    protected $signature = 'images:audit';

    protected $description = 'Report missing local images and unreferenced files without deleting anything';

    public function handle(ImageStore $images): int
    {
        $referenced = [];
        $missing = [];
        $external = 0;
        $local = 0;

        $check = function (?string $path, string $owner) use (
            $images, &$referenced, &$missing, &$external, &$local
        ): void {
            if (! is_string($path) || trim($path) === '') {
                return;
            }

            if ($images->isExternal($path)) {
                $external++;

                return;
            }

            $local++;
            $referenced[$path] = true;

            if (! $images->exists($path)) {
                $missing[] = "{$owner}: {$path}";
            }
        };

        foreach (Development::query()->with('images')->orderBy('id')->get() as $development) {
            $check($development->card_image, "development #{$development->id}.card_image");
            $check($development->hero_image, "development #{$development->id}.hero_image");

            foreach ($development->images as $image) {
                $check($image->path, "development_image #{$image->id}");
            }
        }

        foreach (PropertyImage::query()->orderBy('id')->get() as $image) {
            $check($image->path, "property_image #{$image->id}");
        }

        $orphans = [];
        foreach (Storage::disk($images->disk())->allFiles() as $file) {
            $path = 'images/'.str_replace('\\', '/', $file);
            if (! isset($referenced[$path])) {
                $orphans[] = $path;
            }
        }

        $this->line("Local references: {$local}");
        $this->line("Legacy external URLs: {$external}");
        $this->line('Missing local files: '.count($missing));
        $this->line('Unreferenced disk files: '.count($orphans));

        foreach ($missing as $line) {
            $this->warn('MISSING '.$line);
        }
        foreach (array_slice($orphans, 0, 50) as $path) {
            $this->line('ORPHAN '.$path);
        }
        if (count($orphans) > 50) {
            $this->line('… and '.(count($orphans) - 50).' more orphan(s).');
        }

        return count($missing) > 0 ? self::FAILURE : self::SUCCESS;
    }
}
