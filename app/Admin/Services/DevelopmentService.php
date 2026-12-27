<?php

namespace App\Admin\Services;

use App\Models\Development;
use App\Support\ImageStore;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class DevelopmentService
{
    public function __construct(private readonly ImageStore $images) {}

    /**
     * @param  array<string, mixed>  $data
     * @param  list<UploadedFile>  $galleryFiles
     */
    public function create(
        array $data,
        ?UploadedFile $card,
        ?UploadedFile $hero,
        array $galleryFiles = [],
    ): Development {
        $stored = [];

        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['position'] = $data['position'] ?? ((int) Development::max('position') + 1);

        DB::beginTransaction();
        try {
            $development = Development::create($data);

            if ($card) {
                $path = $this->images->store($card, 'developments', $development->id, $development->slug, 'card');
                $stored[] = $path;
                $development->update(['card_image' => $path]);
            }

            if ($hero) {
                $path = $this->images->store($hero, 'developments', $development->id, $development->slug, 'hero');
                $stored[] = $path;
                $development->update(['hero_image' => $path]);
            }

            $this->storeGallery($development, $galleryFiles, $stored);

            DB::commit();

            return $development->load('images');
        } catch (Throwable $e) {
            DB::rollBack();
            $this->deleteQuietly($stored);
            throw $e;
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<UploadedFile>  $galleryFiles
     * @param  list<int|string>  $removeIds
     */
    public function update(
        Development $development,
        array $data,
        ?UploadedFile $card,
        ?UploadedFile $hero,
        array $galleryFiles = [],
        array $removeIds = [],
        bool $removeCard = false,
        bool $removeHero = false,
    ): Development {
        $oldCard = $development->card_image;
        $oldHero = $development->hero_image;
        $stored = [];
        $removedPaths = [];
        $deleteOldCard = false;
        $deleteOldHero = false;

        DB::beginTransaction();
        try {
            if ($card) {
                $path = $this->images->store($card, 'developments', $development->id, $development->slug, 'card');
                $stored[] = $path;
                $data['card_image'] = $path;
                $deleteOldCard = true;
            } elseif ($removeCard) {
                $data['card_image'] = null;
                $deleteOldCard = true;
            }

            if ($hero) {
                $path = $this->images->store($hero, 'developments', $development->id, $development->slug, 'hero');
                $stored[] = $path;
                $data['hero_image'] = $path;
                $deleteOldHero = true;
            } elseif ($removeHero) {
                $data['hero_image'] = null;
                $deleteOldHero = true;
            }

            $development->update($data);

            $toRemove = $development->images()
                ->whereIn('id', array_map('intval', $removeIds))
                ->get();

            foreach ($toRemove as $image) {
                $removedPaths[] = $image->path;
                $image->delete();
            }

            $this->storeGallery($development, $galleryFiles, $stored);

            DB::commit();
        } catch (Throwable $e) {
            DB::rollBack();
            $this->deleteQuietly($stored);
            throw $e;
        }

        if ($deleteOldCard && $oldCard) {
            $this->deleteQuietly([$oldCard]);
        }
        if ($deleteOldHero && $oldHero) {
            $this->deleteQuietly([$oldHero]);
        }
        $this->deleteQuietly($removedPaths);

        return $development->fresh('images');
    }

    public function delete(Development $development): void
    {
        $paths = array_filter([
            $development->card_image,
            $development->hero_image,
            ...$development->images()->pluck('path')->all(),
        ]);

        DB::transaction(fn () => $development->delete());

        $this->deleteQuietly($paths);
    }

    /**
     * @param  list<UploadedFile>  $files
     * @param  list<string>  $stored
     */
    private function storeGallery(Development $development, array $files, array &$stored): void
    {
        foreach ($files as $file) {
            $path = $this->images->store($file, 'developments', $development->id, $development->slug, 'image', 'gallery');
            $stored[] = $path;
            $development->images()->create([
                'path' => $path,
                'position' => $development->images()->count() + 1,
            ]);
        }
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'development';
        $slug = $base;
        $suffix = 2;

        while (Development::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    /**
     * @param  list<string>  $paths
     */
    private function deleteQuietly(array $paths): void
    {
        foreach ($paths as $path) {
            try {
                $this->images->delete($path);
            } catch (Throwable $e) {
                report($e);
            }
        }
    }
}
