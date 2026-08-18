# Reverb Fix Notes

## What was broken

1. The Livewire components were stored as invalid Blade component files under `resources/views/components/#U26a1doctor.blade.php` and `#U26a1monitor.blade.php`.
2. The views used `<livewire:doctor />` and `<livewire:monitor />`, but there were no real Livewire classes in `app/Livewire`.
3. The event used the default event name while the frontend/Livewire listeners were not using a consistent broadcast name.
4. `laravel-echo` and `pusher-js` were in `devDependencies`; they are needed by the compiled frontend app and were moved to `dependencies`.
5. The app used `CACHE_STORE=database` and `SESSION_DRIVER=database`; this can break `reverb:start` before migrations/database drivers are ready. They were changed to `file` for local testing.
6. Reverb v1.10+ requires `pulse_ingest_interval` and `telescope_ingest_interval`. Runtime fallback config was added in `AppServiceProvider`.

## Required Ubuntu PHP extension

If any artisan command says `Class "DOMDocument" not found`, install PHP XML:

```bash
sudo apt update
sudo apt install php8.4-xml
sudo systemctl restart nginx php8.4-fpm 2>/dev/null || true
```

For other PHP versions, use `php8.3-xml`, `php8.2-xml`, etc.

## Run commands

```bash
composer install
npm install
php artisan optimize:clear
php artisan migrate
npm run build
```

Terminal 1:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Terminal 2:

```bash
php artisan reverb:start --host=0.0.0.0 --port=8080 --debug
```

Open:

```text
http://127.0.0.1:8000
http://127.0.0.1:8000/monitor
```

If using Herd/Laragon domain, open `/` for doctor control and `/monitor` for TV.

## If TV is another device

Set LAN IP in `.env`:

```env
APP_URL=http://192.168.1.10:8000
REVERB_HOST=192.168.1.10
REVERB_PORT=8080
REVERB_SCHEME=http
VITE_REVERB_HOST=192.168.1.10
VITE_REVERB_PORT=8080
VITE_REVERB_SCHEME=http
```

Then rebuild:

```bash
php artisan optimize:clear
npm run build
```

Run Laravel with:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Run Reverb with:

```bash
php artisan reverb:start --host=0.0.0.0 --port=8080 --debug
```
