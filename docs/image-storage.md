# Spring Realty image storage

## The contract

Every new upload lives under `public/images` and every local database reference
starts with `images/`:

```
public/images/{entity}/{id}-{slug}/{role}-{random}.{ext}
public/images/{entity}/{id}-{slug}/gallery/image-{random}.{ext}
```

Examples:

```
properties/27-unity-parkside-2-bedroom-standard-balcony/gallery/image-a1b2c3d4.jpg
developments/4-156-elara/card-7c8d9e0f.jpg
```

The database stores the same value without a leading slash:

```
images/properties/27-unity-parkside-2-bedroom-standard-balcony/gallery/image-a1b2c3d4.jpg
```

The `id` is the owning record's immutable ID. The slug is a readable snapshot;
renaming a record does not rename an existing folder. The database path is
always the source of truth. New uploads never use the original filename.

## Allowed entities and roles

`config/images.php` is the allow-list. Unknown entities or roles are rejected
before a folder is created.

| Entity | Roles | Gallery collection |
|---|---|---|
| `developments` | `card`, `hero`, `image`, `gallery` | `gallery` |
| `properties` | `image`, `gallery` | `gallery` |

Limits: 5 MB per image, JPG/PNG/WebP/AVIF/GIF only, up to 20 files per form
submission. SVG uploads are intentionally forbidden.

## The single writer

`App\Support\ImageStore` is the only place that writes uploads or builds
canonical paths. It stores, moves, imports legacy bytes, returns URLs and
guards deletion. Local images are served directly from `public/images`; no
symlink is required.

Lifecycle:

- **Create:** store file → write DB row.
- **Replace:** store new file → update DB → delete old file after commit.
- **Remove/delete:** delete DB rows → delete local files after commit.
- External URLs are tolerated on read for legacy data but are never deleted by
  `ImageStore`.

## Maintenance commands

```bash
php artisan images:normalize          # adopt legacy local files into the canonical layout
php artisan images:localize           # download reachable legacy external URLs locally
php artisan images:audit              # report missing local files and unreferenced disk files
php artisan content:curate-covers    # apply confirmed editorial cover ordering (idempotent)
```

`images:normalize` copies from `storage/app/public` and leaves legacy source
copies in place unless `--cleanup-legacy` is passed and every import succeeded.
Asset adoption does not change content timestamps. Run the audit after every
storage migration.

For this rebuild:

- 22 existing local property images were adopted into `public/images`.
- 20 unreachable Elara references were repaired from the existing local
  `156-elara/page-*.jpg` source photos and adopted.
- 34 remaining external references were downloaded into local storage.
- `content:curate-covers` moved each Unity Parkside listing's exterior/amenity
  photo to position 1 and added a clean Elara exterior cover (derived from the
  official brochure cover) to the Elara development and all six Elara listings.
- Final audit after curation: **83 local references, 0 external URLs, 0 missing,
  0 orphans**.

The Elara covers intentionally reuse the single clean exterior photo available
in the supplied assets; floor plans remain as secondary images. Individual
property photography from the developer would allow six distinct covers.

## Backup and restore

The database and `public/images/` (plus the legacy `storage/app/public/` copy
until cleanup is approved) must be backed up together. A restore containing
only one side produces broken URLs. `images:audit` is the post-restore check.

`public/images` is runtime data and is intentionally gitignored. Uploaded
images belong to backups, not commits.

## Server limits

The Nginx site for `springreallty.com` must allow the same maximum as the app
(`client_max_body_size 64m`). PHP-FPM is configured for 10 MB per file and
64 MB per request; the application enforces the client-facing 5 MB per-image
limit. Recheck effective limits with `php-fpm8.4 -i` and `nginx -T` after any
server maintenance.
