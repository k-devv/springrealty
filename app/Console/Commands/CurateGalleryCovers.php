<?php

namespace App\Console\Commands;

use App\Models\Development;
use App\Models\Property;
use App\Support\ImageStore;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class CurateGalleryCovers extends Command
{
    protected $signature = 'content:curate-covers {--dry-run : Report what would change without writing}';

    protected $description = 'Curate confirmed gallery cover order for Unity Parkside and 156 Elara';

    public function handle(ImageStore $images): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $changes = 0;
        $skipped = 0;

        $this->curateUnityParkside($images, $dryRun, $changes, $skipped);
        $this->curateElara($images, $dryRun, $changes, $skipped);

        $this->info("Curated changes {$changes}; skipped {$skipped}.");

        return self::SUCCESS;
    }

    private function curateUnityParkside(ImageStore $images, bool $dryRun, int &$changes, int &$skipped): void
    {
        $development = Development::where('slug', 'unity-parkside')->first();

        if (! $development) {
            return;
        }

        foreach (Property::where('development_id', $development->id)->with('images')->orderBy('id')->get() as $property) {
            $ordered = $property->images->values();
            $cover = $ordered->first(fn ($image) => str_ends_with(strtolower($image->path), '.webp'));

            if (! $cover) {
                $skipped++;

                continue;
            }

            if ($ordered->first()->id === $cover->id) {
                $skipped++;

                continue;
            }

            $newOrder = collect([$cover])
                ->merge($ordered->reject(fn ($image) => $image->id === $cover->id))
                ->values();

            if ($dryRun) {
                $this->line("[dry-run] Unity Parkside #{$property->id} cover → {$cover->path}");
                $changes++;

                continue;
            }

            DB::transaction(function () use ($newOrder): void {
                foreach ($newOrder as $index => $image) {
                    DB::table('property_images')->where('id', $image->id)->update(['position' => $index + 1]);
                }
            });

            $changes++;
            $this->line("Unity Parkside #{$property->id} cover → {$cover->path}");
        }
    }

    private function curateElara(ImageStore $images, bool $dryRun, int &$changes, int &$skipped): void
    {
        $development = Development::with('images')->where('slug', '156-elara')->first();
        $assetPath = resource_path('images/curated/156-elara-exterior.jpg');

        if (! $development || ! is_file($assetPath)) {
            $this->warn('156 Elara development or curated cover asset not found.');

            return;
        }

        $bytes = (string) file_get_contents($assetPath);
        $assetHash = hash('sha256', $bytes);
        $hashOf = function (?string $path) use ($images): ?string {
            $relative = $images->diskPath($path);
            if (! $relative || ! Storage::disk($images->disk())->exists($relative)) {
                return null;
            }

            return hash('sha256', (string) Storage::disk($images->disk())->get($relative));
        };

        foreach (['card_image' => 'card', 'hero_image' => 'hero'] as $field => $role) {
            if ($hashOf($development->{$field}) === $assetHash) {
                $skipped++;

                continue;
            }

            if ($dryRun) {
                $this->line("[dry-run] 156 Elara development {$field} → curated exterior");
                $changes++;

                continue;
            }

            $old = $development->{$field};
            $new = $images->storeContents($bytes, 'jpg', 'developments', $development->id, $development->slug, $role);
            DB::table('developments')->where('id', $development->id)->update([$field => $new]);
            $development->{$field} = $new;

            if ($old) {
                try {
                    $images->delete($old);
                } catch (Throwable $e) {
                    report($e);
                }
            }

            $changes++;
            $this->line("156 Elara development {$field} → curated exterior");
        }

        $gallery = $development->images()->get();
        $existingCover = $gallery->first(fn ($image) => $hashOf($image->path) === $assetHash);

        if (! $existingCover) {
            if ($dryRun) {
                $this->line('[dry-run] 156 Elara fallback gallery → prepend curated exterior');
                $changes++;
            } else {
                $path = $images->storeContents($bytes, 'jpg', 'developments', $development->id, $development->slug, 'image', 'gallery');
                DB::table('development_images')->insert([
                    'development_id' => $development->id,
                    'path' => $path,
                    'position' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $this->orderDevelopmentGallery($development);
                $changes++;
                $this->line("156 Elara fallback gallery → {$path}");
            }
        } elseif ($gallery->first()->id !== $existingCover->id) {
            if ($dryRun) {
                $this->line('[dry-run] 156 Elara fallback gallery → move curated exterior first');
                $changes++;
            } else {
                DB::table('development_images')->where('id', $existingCover->id)->update(['position' => 0]);
                $this->orderDevelopmentGallery($development);
                $changes++;
                $this->line('156 Elara fallback gallery → curated exterior moved first');
            }
        } else {
            $skipped++;
        }

        foreach (Property::where('development_id', $development->id)->with('images')->orderBy('id')->get() as $property) {
            $imagesForProperty = $property->images;
            $cover = $imagesForProperty->first(fn ($image) => $hashOf($image->path) === $assetHash);

            if (! $cover) {
                if ($dryRun) {
                    $this->line("[dry-run] 156 Elara #{$property->id} → prepend curated exterior cover");
                    $changes++;

                    continue;
                }

                $path = $images->storeContents($bytes, 'jpg', 'properties', $property->id, $property->slug, 'cover', 'gallery');
                DB::table('property_images')->insert([
                    'property_id' => $property->id,
                    'path' => $path,
                    'position' => 0,
                    'alt_text' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $this->orderPropertyGallery($property);
                $changes++;
                $this->line("156 Elara #{$property->id} → {$path}");
            } elseif ($imagesForProperty->first()->id !== $cover->id) {
                if ($dryRun) {
                    $this->line("[dry-run] 156 Elara #{$property->id} → move curated exterior first");
                    $changes++;
                } else {
                    DB::table('property_images')->where('id', $cover->id)->update(['position' => 0]);
                    $this->orderPropertyGallery($property);
                    $changes++;
                    $this->line("156 Elara #{$property->id} → curated exterior moved first");
                }
            } else {
                $skipped++;
            }
        }
    }

    private function orderDevelopmentGallery(Development $development): void
    {
        $images = $development->images()->get();

        DB::transaction(function () use ($images): void {
            foreach ($images as $index => $image) {
                DB::table('development_images')->where('id', $image->id)->update(['position' => $index + 1]);
            }
        });
    }

    private function orderPropertyGallery(Property $property): void
    {
        $images = $property->images()->get();

        DB::transaction(function () use ($images): void {
            foreach ($images as $index => $image) {
                DB::table('property_images')->where('id', $image->id)->update(['position' => $index + 1]);
            }
        });
    }
}
