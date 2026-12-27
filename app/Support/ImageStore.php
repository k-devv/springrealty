<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

/**
 * The single gateway for uploaded images.
 *
 * Contract:
 *   public/images/{entity}/{id}-{slug}/{role}-{random}.{ext}
 *   public/images/{entity}/{id}-{slug}/{collection}/{role}-{random}.{ext}
 *
 * The database stores the relative path beginning with "images/". External
 * URLs are tolerated for legacy rows but are never written by new uploads.
 */
class ImageStore
{
    public function disk(): string
    {
        return (string) config('images.disk', 'images');
    }

    public function store(
        UploadedFile $file,
        string $entity,
        int|string $id,
        ?string $slug,
        string $role,
        ?string $collection = null,
    ): string {
        $this->assertEntityAndRole($entity, $role);
        $this->assertFile($file);

        $folder = $this->folder($entity, $id, $slug, $collection);
        $extension = $this->extension($file);
        $filename = $this->filename($role, $extension);
        $stored = Storage::disk($this->disk())->putFileAs($folder, $file, $filename);

        if (! is_string($stored) || $stored === '') {
            throw new RuntimeException('Image could not be stored: '.$folder.'/'.$filename);
        }

        return 'images/'.$stored;
    }

    /**
     * Copy a legacy file from another disk into the canonical images layout.
     * The source is left in place until the migration has been verified.
     */
    public function importFrom(
        string $sourceDisk,
        string $sourcePath,
        string $entity,
        int|string $id,
        ?string $slug,
        string $role,
        ?string $collection = null,
    ): ?string {
        $this->assertEntityAndRole($entity, $role);
        $sourcePath = ltrim(str_replace('\\', '/', $sourcePath), '/');

        if ($sourcePath === '' || str_contains($sourcePath, '..')) {
            return null;
        }

        $source = Storage::disk($sourceDisk);
        if (! $source->exists($sourcePath)) {
            return null;
        }

        $extension = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION));
        if (! in_array($extension, config('images.extensions', []), true)) {
            return null;
        }

        $folder = $this->folder($entity, $id, $slug, $collection);
        $target = $folder.'/'.$this->filename($role, $extension);
        $stream = $source->readStream($sourcePath);

        if ($stream === false) {
            return null;
        }

        Storage::disk($this->disk())->makeDirectory($folder);
        $written = Storage::disk($this->disk())->put($target, $stream);
        if (is_resource($stream)) {
            fclose($stream);
        }

        if (! $written) {
            return null;
        }

        return 'images/'.$target;
    }

    /**
     * Move a legacy local file that already lives on the images disk into the
     * canonical folder. External URLs and paths outside images/ are skipped.
     */
    public function move(
        ?string $oldPath,
        string $entity,
        int|string $id,
        ?string $slug,
        string $role,
        ?string $collection = null,
    ): ?string {
        $this->assertEntityAndRole($entity, $role);
        $relative = $this->relativePath($oldPath);

        if ($relative === null || ! Storage::disk($this->disk())->exists($relative)) {
            return null;
        }

        $extension = strtolower(pathinfo($relative, PATHINFO_EXTENSION));
        if (! in_array($extension, config('images.extensions', []), true)) {
            return null;
        }

        $folder = $this->folder($entity, $id, $slug, $collection);
        $target = $folder.'/'.$this->filename($role, $extension);
        Storage::disk($this->disk())->makeDirectory($folder);
        Storage::disk($this->disk())->move($relative, $target);

        return 'images/'.$target;
    }

    /**
     * Store raw image bytes fetched by a trusted maintenance command (for
     * example images:localize). Extension is constrained to the allow-list.
     */
    public function storeContents(
        string $contents,
        string $extension,
        string $entity,
        int|string $id,
        ?string $slug,
        string $role,
        ?string $collection = null,
    ): string {
        $this->assertEntityAndRole($entity, $role);
        $extension = strtolower($extension);

        if ($contents === '' || ! in_array($extension, config('images.extensions', []), true)) {
            throw new InvalidArgumentException('Unsupported or empty image content.');
        }

        $folder = $this->folder($entity, $id, $slug, $collection);
        $filename = $this->filename($role, $extension);
        $stored = Storage::disk($this->disk())->put($folder.'/'.$filename, $contents);

        if (! $stored) {
            throw new RuntimeException('Image could not be stored: '.$folder.'/'.$filename);
        }

        return 'images/'.$folder.'/'.$filename;
    }

    public function delete(?string $path): bool
    {
        $relative = $this->relativePath($path);

        if ($relative === null) {
            return false;
        }

        return Storage::disk($this->disk())->delete($relative);
    }

    public function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }

    public function diskPath(?string $path): ?string
    {
        return $this->relativePath($path);
    }

    public function exists(?string $path): bool
    {
        $relative = $this->relativePath($path);

        return $relative !== null && Storage::disk($this->disk())->exists($relative);
    }

    public function isExternal(?string $path): bool
    {
        return is_string($path)
            && (str_starts_with($path, 'http://') || str_starts_with($path, 'https://'));
    }

    public function folder(
        string $entity,
        int|string $id,
        ?string $slug,
        ?string $collection = null,
    ): string {
        $this->assertEntity($entity);
        $id = preg_replace('/[^0-9]/', '', (string) $id);

        if ($id === '') {
            throw new InvalidArgumentException('Image folder requires a numeric ID.');
        }

        $folder = $entity.'/'.$id.'-'.$this->slug($slug);

        if ($collection !== null && $collection !== '') {
            $folder .= '/'.Str::slug($collection);
        }

        return $folder;
    }

    public function slug(?string $slug): string
    {
        $slug = Str::limit(Str::slug((string) $slug), (int) config('images.slug_max_length', 60), '');

        return $slug !== '' ? $slug : 'item';
    }

    public function filename(string $role, string $extension): string
    {
        $role = Str::slug($role) ?: 'image';

        return $role.'-'.Str::lower(Str::random((int) config('images.random_length', 8))).'.'.$extension;
    }

    private function assertEntity(string $entity): void
    {
        if (! array_key_exists($entity, config('images.entities', []))) {
            throw new InvalidArgumentException('Unknown image entity: '.$entity);
        }
    }

    private function assertEntityAndRole(string $entity, string $role): void
    {
        $this->assertEntity($entity);

        if (! in_array($role, config('images.entities.'.$entity.'.roles', []), true)) {
            throw new InvalidArgumentException('Unknown image role "'.$role.'" for '.$entity.'.');
        }
    }

    private function assertFile(UploadedFile $file): void
    {
        if (! $file->isValid()) {
            throw new InvalidArgumentException('Uploaded image is not valid.');
        }

        if ($file->getSize() > ((int) config('images.max_kb', 5120) * 1024)) {
            throw new InvalidArgumentException('Uploaded image exceeds the size limit.');
        }
    }

    private function extension(UploadedFile $file): string
    {
        $extension = strtolower($file->extension() ?: $file->guessExtension() ?: 'jpg');

        if (! in_array($extension, config('images.extensions', []), true)) {
            throw new InvalidArgumentException('Unsupported image extension: '.$extension);
        }

        return $extension;
    }

    /**
     * Turn a DB path into a disk-relative path. Rejects traversal and external
     * URLs, so deletion can never escape the images directory.
     */
    private function relativePath(?string $path): ?string
    {
        if (! $path || $this->isExternal($path)) {
            return null;
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');
        if (! str_starts_with($path, 'images/')) {
            return null;
        }

        $relative = Str::after($path, 'images/');

        if ($relative === '' || str_contains($relative, '..') || str_contains($relative, '\\')) {
            return null;
        }

        return $relative;
    }
}
