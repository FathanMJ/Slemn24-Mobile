# Setup Laravel WebSocket untuk Live Chat

## 1. Install Dependencies

```bash
cd slemn24_web
composer require beyondcode/laravel-websockets
composer require pusher/pusher-php-server
php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider" --tag="migrations"
php artisan migrate
php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider" --tag="config"
```

## 2. Update .env

```env
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=local
PUSHER_APP_KEY=local-key
PUSHER_APP_SECRET=local-secret
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
PUSHER_SCHEME=http
```

## 3. Run WebSocket Server

```bash
php artisan websockets:serve
```

## 4. Run Laravel Queue (untuk broadcasting)

```bash
php artisan queue:work
```

atau untuk development:

```bash
php artisan queue:listen
```

