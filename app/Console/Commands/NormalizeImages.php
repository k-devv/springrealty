<?php

namespace App\Console\Commands;

use App\Models\Development;
use App\Models\Property;
use App\Support\ImageStore;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class NormalizeImages extends Command
{
    protected $signature = 'images:normalize
        {--dry-run : Report what would change without writing anything}
        {--cleanup-legacy : Remove legacy storage/app/public copies after every import succeeds}';

    protected $description = 'Adopt legacy local images into the canonical public/images layout';

    public function handle(ImageStore $images): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $moved = 0;
        $skipped = 0;
        $missing = 0;
        $legacySources = [];

        $normalize = function ($model, string $field, string $entity, int|string $id, ?string $slug, string $role, ?string $collection = null) use (
            $images, $dryRun, &$moved, &$skipped, &$missing, &$legacySources
        ): void {
            $oldPath = $model->{$field};
            if (! is_string($oldPath) || trim($oldPath) === '') {
                $skipped++;

                return;
            }

            if ($images->isExternal($oldPath)) {
                $skipped++;

                return;
            }

            $canonicalPrefix = 'images/'.$entity.'/'.$id.'-';
            if (str_starts_with($oldPath, $canonicalPrefix)) {
                $skipped++;

                return;
            }

            if ($dryRun) {
                $this->line("[dry-run] {$entity} #{$model->id}.{$field}: {$oldPath}");
                $moved++;

                return;
            }

            $newPath = null;
            if (str_starts_with($oldPath, 'images/')) {
                $newPath = $images->move($oldPath, $entity, $id, $slug, $role, $collection);
            } else {
                $newPath = $images->importFrom('public', $oldPath, $entity, $id, $slug, $role, $collection);
                if ($newPath) {
                    $legacySources['public:'.$oldPath] = $oldPath;
                }
            }

            if (! $newPath) {
                $this->warn("Missing or unsupported image for {$entity} #{$model->id}.{$field}: {$oldPath}");
                $missing++;

                return;
            }

            // Maintenance path rewrites are not content edits; keep history intact.
            $model->timestamps = false;
            $model->update([$field => $newPath]);
            $model->timestamps = true;
            $moved++;
            $this->line("{$entity} #{$model->id}.{$field} → {$newPath}");
        };

        Development::query()->with('images')->orderBy('id')->each(function (Development $development) use ($normalize): void {
            $normalize($development, 'card_image', 'developments', $development->id, $development->slug, 'card');
            $normalize($development, 'hero_image', 'developments', $development->id, $development->slug, 'hero');

            foreach ($development->images as $image) {
                $normalize($image, 'path', 'developments', $development->id, $development->slug, 'image', 'gallery');
            }
        });

        Property::query()->with('images')->orderBy('id')->each(function (Property $property) use ($normalize): void {
            foreach ($property->images as $image) {
                $normalize($image, 'path', 'properties', $property->id, $property->slug, 'image', 'gallery');
            }
        });

        if (! $dryRun && $this->option('cleanup-legacy') && $missing === 0) {
            foreach ($legacySources as $legacyPath) {
                Storage::disk('public')->delete($legacyPath);
            }
            $this->info('Removed '.count($legacySources).' legacy source file(s).');
        }

        $this->info("Normalised {$moved}; skipped {$skipped}; missing {$missing}.");

        return $missing > 0 ? self::FAILURE : self::SUCCESS;
    }
}
