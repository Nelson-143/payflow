# PayFlow Ubuntu deployment and asset safety

Customer uploads belong in `storage/app/public`, not in the application release directory. Before replacing a release:

1. Open **Backpack → System & Backups** and download the asset backup ZIP.
2. Back up the database separately with your normal MySQL backup process.
3. Deploy the updated code without deleting the server's shared `storage` directory.
4. Point the new release's `storage` directory to that shared directory, or restore the ZIP from **System & Backups**.
5. Run `php artisan storage:link`, `php artisan migrate --force`, and `php artisan optimize:clear`.
6. Verify Database, Cache, Asset pool, and Storage link are green on the system-status screen.

For zero-loss deployments, keep `storage` as a persistent shared directory outside versioned release folders and symlink each release to it. The ZIP workflow is a recovery and migration mechanism, not a replacement for scheduled off-server backups.
