<?php

namespace App\Admin\Services;

use App\Models\Property;
use App\Support\ImageStore;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class PropertyService
{
    public function __construct(private readonly ImageStore $images) {}

    /**
     * @param  array<string, mixed>  $data
     * @param  list<UploadedFile>  $files
     */
    public function create(array $data, array $files = []): Property
    {
        $stored = [];

        DB::beginTransaction();
        try {
            $property = Property::create($data);

            foreach ($files as $file) {
                $path = $this->images->store($file, 'properties', $property->id, $property->slug, 'image', 'gallery');
                $stored[] = $path;
                $property->images()->create([
                    'path' => $path,
                    'position' => $property->images()->count() + 1,
                ]);
            }

            DB::commit();

            return $property->load(['development', 'images']);
        } catch (Throwable $e) {
            DB::rollBack();
            $this->deleteQuietly($stored);
            throw $e;
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<UploadedFile>  $files
     * @param  list<int|string>  $removeIds
     * @param  array<int|string, int|string>  $order
     */
    public function update(
        Property $property,
        array $data,
        array $files = [],
        array $removeIds = [],
        array $order = [],
    ): Property {
        $stored = [];
        $removedPaths = [];

        DB::beginTransaction();
        try {
            $property->update($data);

            $toRemove = $property->images()
                ->whereIn('id', array_map('intval', $removeIds))
                ->get();

            foreach ($toRemove as $image) {
                $removedPaths[] = $image->path;
                $image->delete();
            }

            $remaining = $property->images()->get()->all();
            usort($remaining, function ($a, $b) use ($order): int {
                $aOrder = (int) ($order[$a->id] ?? $order[(string) $a->id] ?? $a->position ?? 0);
                $bOrder = (int) ($order[$b->id] ?? $order[(string) $b->id] ?? $b->position ?? 0);

                return [$aOrder, $a->id] <=> [$bOrder, $b->id];
            });

            foreach ($remaining as $index => $image) {
                $position = $index + 1;
                if ((int) $image->position !== $position) {
                    $image->update(['position' => $position]);
                }
            }

            foreach ($files as $file) {
                $path = $this->images->store($file, 'properties', $property->id, $property->slug, 'image', 'gallery');
                $stored[] = $path;
                $property->images()->create([
                    'path' => $path,
                    'position' => $property->images()->count() + 1,
                ]);
            }

            DB::commit();
        } catch (Throwable $e) {
            DB::rollBack();
            $this->deleteQuietly($stored);
            throw $e;
        }

        // Only delete old files after the database transaction has committed.
        $this->deleteQuietly($removedPaths);

        return $property->fresh(['development', 'images']);
    }

    public function delete(Property $property): void
    {
        $paths = $property->images()->pluck('path')->all();

        DB::transaction(fn () => $property->delete());

        $this->deleteQuietly($paths);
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
