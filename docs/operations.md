# Operations runbook

## Backups

Back up together:

- MySQL database (`mysqldump --single-transaction --routines --triggers`)
- entire application tree, including `.env`
- `public/` and `storage/app/public/`
- Nginx vhost and PHP-FPM configuration
- a manifest of paths, permissions, sizes and SHA-256 hashes

The rebuild backup was verified by extracting the full archive, checking every
file hash, restoring the database into a temporary database and matching table
checksums and row counts. A backup is not considered valid until that restore
test passes.

## Deployment

1. Run `php artisan test --compact` locally.
2. Build admin assets with `npm run build` and include `public/build`.
3. Deploy only from a committed revision; never copy an unexplained working
   tree into production.
4. Take a fresh production backup.
5. Put the site in a short maintenance window for migrations and media
   adoption.
6. Deploy code, run `php artisan migrate --force`, then:

   ```bash
   php artisan images:normalize
   php artisan images:localize
   php artisan images:audit
   php artisan content:curate-covers
   php artisan optimize:clear
   php artisan optimize
   ```

7. Reload Nginx only after `nginx -t` passes.
8. Smoke-test login, one upload, one edit and all public pages.

Do not run migrations against production without first running the same
migrations against a restored copy of production data.

## Nginx upload configuration

The active `springreallty.com` server must include:

```nginx
client_max_body_size 64m;
location ^~ /images/ {
    try_files $uri =404;
    access_log off;
    add_header Cache-Control "public, max-age=2592000";
}
```

The default Nginx body limit is 1 MB and rejects real phone photos before PHP
or Laravel sees them. The `/images/` prefix location also prevents accidental
script execution from a public upload folder.

## Rollback

Keep the previous application archive, database dump and media archive until
the client has used the new admin successfully. Rollback is:

1. Restore the database dump.
2. Restore the application tree or previous release archive.
3. Restore `public/images/` and the legacy upload folder.
4. Clear caches and reload PHP-FPM/Nginx.
5. Re-run `php artisan images:audit`.

The original pre-rebuild `storage/app/public` files are kept intact while the
new canonical copies are verified, so media rollback is non-destructive.

## Theme and access

- `/admin` defaults to dark; a light-mode preference is stored in the
  `admin-theme` cookie.
- Admin access requires `is_admin = true` (or a configured bootstrap email in
  `ADMIN_EMAILS`). Keep Google OAuth redirect URLs set for the live domain.
- Never add `admin/*` to CSRF exclusions again.
