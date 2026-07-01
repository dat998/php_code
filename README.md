# Laravel Docker Project

Du an Laravel chay bang Docker voi PHP-FPM, Nginx va MySQL.

## Chay du an

```bash
docker compose up -d --build
```

Mo ung dung tai:

```text
http://localhost:8088
```

## Lenh thuong dung

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan test
docker compose exec app composer install
docker compose down
```

MySQL duoc map ra may host o port `3307`.
