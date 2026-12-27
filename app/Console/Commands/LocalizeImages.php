<?php

namespace App\Console\Commands;

use App\Models\Development;
use App\Models\Property;
use App\Support\ImageStore;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Throwable;

class LocalizeImages extends Command
{
    protected $signature = 'images:localize {--dry-run : Show which external URLs would be localized}';

    protected $description = 'Download legacy external image URLs into the canonical local images disk';

    public function handle(ImageStore $images): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $localized = 0;
        $skipped = 0;
        $failed = 0;
        $downloads = [];

        $handle = function ($model, string $field, string $entity, int|string $id, ?string $slug, string $role, ?string $collection = null) use (
            $images, $dryRun, &$localized, &$skipped, &$failed, &$downloads
        ): void {
            $url = $model->{$field};

            if (! $images->isExternal($url)) {
                $skipped++;

                return;
            }

            if ($dryRun) {
                $this->line("[dry-run] {$entity} #{$id}.{$field}: {$url}");
                $localized++;

                return;
            }

            if (! array_key_exists($url, $downloads)) {
                $downloads[$url] = $this->download($url);
            }

            $download = $downloads[$url];

            if (! $download['ok']) {
                $this->warn("Could not download {$url}: {$download['error']}");
                $failed++;

                return;
            }

            try {
                $newPath = $images->storeContents(
                    $download['body'],
                    $download['extension'],
                    $entity,
                    $id,
                    $slug,
                    $role,
                    $collection,
                );

                // Adopting an asset is a storage migration, not a content edit.
                $model->timestamps = false;
                $model->update([$field => $newPath]);
                $model->timestamps = true;
                $localized++;
                $this->line("{$entity} #{$id}.{$field} → {$newPath}");
            } catch (Throwable $e) {
                report($e);
                $this->warn("Could not store {$url}: {$e->getMessage()}");
                $failed++;
            }
        };

        Development::query()->with('images')->orderBy('id')->each(function (Development $development) use ($handle): void {
            $handle($development, 'card_image', 'developments', $development->id, $development->slug, 'card');
            $handle($development, 'hero_image', 'developments', $development->id, $development->slug, 'hero');

            foreach ($development->images as $image) {
                $handle($image, 'path', 'developments', $development->id, $development->slug, 'image', 'gallery');
            }
        });

        Property::query()->with('images')->orderBy('id')->each(function (Property $property) use ($handle): void {
            foreach ($property->images as $image) {
                $handle($image, 'path', 'properties', $property->id, $property->slug, 'image', 'gallery');
            }
        });

        $this->info("Localized {$localized}; skipped {$skipped}; failed {$failed}.");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @return array{ok: bool, body?: string, extension?: string, error?: string}
     */
    private function download(string $url): array
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'SpringRealtyAssetLocalizer/1.0',
                'Accept' => 'image/avif,image/webp,image/png,image/jpeg,image/*;q=0.8',
            ])->connectTimeout(15)->timeout(60)->get($url);
        } catch (Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }

        if (! $response->successful()) {
            return ['ok' => false, 'error' => 'HTTP '.$response->status()];
        }

        $body = $response->body();
        if ($body === '' || strlen($body) > ((int) config('images.max_kb', 5120) * 1024)) {
            return ['ok' => false, 'error' => 'empty or over size limit'];
        }

        $mime = strtolower(trim(explode(';', (string) $response->header('Content-Type'))[0]));
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            'image/avif' => 'avif',
        ];

        if (! isset($extensions[$mime])) {
            return ['ok' => false, 'error' => 'unsupported content type '.$mime];
        }

        return ['ok' => true, 'body' => $body, 'extension' => $extensions[$mime]];
    }
}
