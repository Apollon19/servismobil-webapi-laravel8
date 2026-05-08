# Deploy with Docker (development / local network)

This project includes a simple Docker setup (PHP-FPM, Nginx, MySQL) for local testing or lightweight deployment on a server in your LAN.

Quick start:

1. Copy your `.env` from `.env.example` and set database variables to match `docker-compose.yml`, or edit `docker-compose.yml` to set desired DB creds.

2. Build and run containers:

```bash
docker compose up -d --build
```

3. Generate app key and prepare app (run inside `app` container):

```bash
docker compose exec app bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan storage:link
exit
```

4. Open browser on another machine in your LAN and visit `http://SERVER_IP` (find IP with `ip addr` or `hostname -I` on server).

Notes:
- `docker-compose.yml` exposes port 80. If your server already has nginx, stop it or change the mapped port.
- For production use consider using Docker secrets, a managed database, and HTTPS (Traefik/Let's Encrypt).
