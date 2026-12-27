# Spring Realty backend architecture

Spring Realty is a Laravel 13 property showcase for Tatu City developments. The
public site is a lead-generation experience; `/admin` is a private workspace for
the client to maintain developments, listings and photography.

## Request flow

```
HTTP
 ├─ Public routes (routes/web.php)
 │   ├─ HomeController
 │   ├─ PropertyController
 │   ├─ SitemapController
 │   └─ AuthController (sign in / Google / sign out)
 └─ Admin routes (routes/admin.php)
     └─ auth + admin middleware
         ├─ PropertyController  → PropertyService  → ImageStore
         └─ DevelopmentController → DevelopmentService → ImageStore
```

Admin routes live under `/admin` and are isolated from the public site. The
admin workspace defaults to dark mode and stores an explicit light-mode choice
in an `admin-theme` cookie. Public pages never read that theme.

## Data model

```
developments 1 ─── * properties 1 ─── * property_images
      │
      └──── * development_images
```

### `developments`

Owns the identity and presentation of a development: name, slug, developer,
card tagline, hero description, menu description, card image, hero image,
visibility and ordering. The original seven developments are seeded by the
rebuild migration from the content that was previously hardcoded in Blade.

### `properties`

Every listing belongs to a development. The listing keeps its own commercial
and descriptive facts: title, slug, description, price, location, unit type,
status, bedrooms, bathrooms, sizes, completion, payment plan, links, features
and flags.

- `slug` is generated once and is unique at database level.
- `key_features` is a canonical JSON array in the database, exposed as an array
  by the model. The mutator accepts comma, pipe or newline-separated admin text
  so legacy input can never crash or silently disappear.
- Unit types and statuses come from `config/properties.php`.
- Original content timestamps are preserved by the rebuild migrations.

### Media tables

`property_images` and `development_images` store ordered gallery rows. Local
paths are relative values beginning with `images/`; see
[`image-storage.md`](image-storage.md). A gallery's position 1 is its cover.

## Services and lifecycle

Controllers validate through `PropertyRequest` or `DevelopmentRequest`, then
hand writes to `App\Admin\Services\PropertyService` or
`DevelopmentService`. Services own transactions and file cleanup; controllers
only coordinate HTTP.

Create/update ordering:

1. Store new files through `ImageStore`.
2. Write the model and child rows inside a database transaction.
3. After commit, delete replaced/removed local files.
4. If a transaction fails, new files are removed and the old files remain.

`ImageStore::delete` ignores external URLs and paths outside `images/`, so a
bad row cannot delete application files.

## Public compatibility

Public controllers load `development` and `development.images` alongside each
listing. Views resolve images through model helpers instead of concatenating
storage paths. Legacy numeric property URLs return a permanent redirect to the
canonical slug URL. Development content is read from the database for home
cards, navigation, filters, listing headers and property fallbacks; editorial
copy, contact numbers and public styling remain in their existing views.

## Authorization and configuration

- Admin routes require `auth` plus `AdminOnly` (`is_admin`).
- `ADMIN_EMAILS` is read through `config/auth.php`, so `config:cache` is safe.
- CSRF protection is enabled for every POST/PUT/PATCH/DELETE route.
- `SITE_URL` provides the canonical sitemap origin.
- Google credentials live in `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` and
  `GOOGLE_REDIRECT_URL`.

## Verification

Run `php artisan test --compact`. The suite covers the admin gate, pagination,
Property Logs, property CRUD, development CRUD, multi-image uploads, ordering,
removal cleanup, legacy feature formats, external image localization, sitemap
and public rendering. A staging rehearsal from the production backup is the
required gate before production migrations.
