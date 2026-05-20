# TZ Amopoint Laravel

Небольшой Laravel-проект для тестового задания.

Что умеет:

- забирает случайную шутку из внешнего API;
- сохраняет результат в таблицу `jokes`;
- отдаёт список сохранённых записей через `GET /jokes`;
- умеет фильтровать записи через query-параметры;
- содержит Swagger UI и Postman-коллекцию для проверки.

## Стек

- PHP 8.4
- Laravel 13
- MySQL 8
- Nginx
- Docker Compose
- Swagger UI

## Быстрый старт

Собрать PHP-образ:

```bash
docker compose build app
```

Поднять основные сервисы:

```bash
docker compose up -d nginx app db swagger
```

Установить зависимости:

```bash
docker compose exec app composer install
```

Применить миграции:

```bash
docker compose exec app php artisan migrate:fresh
```

Закинуть пару стартовых записей в `jokes`:

```bash
docker compose exec app php artisan db:seed --class=JokeSeeder
```

## Важно Про Scheduler

Scheduler специально не запускается вместе с обычным `docker compose up -d nginx app db swagger`.

Его нужно запускать отдельно:

```bash
docker compose --profile scheduler up -d scheduler
```

Это сделано намеренно. Если scheduler стартует незаметно в фоне, а параллельно вручную запускать `php artisan jokes:fetch`, в базу будут добавляться лишние записи. Поэтому обычная команда поднимает только приложение, БД, nginx и Swagger, а периодический сбор данных включается отдельным действием.

Остановить scheduler:

```bash
docker compose stop scheduler
```

Посмотреть расписание:

```bash
docker compose exec app php artisan schedule:list
```

Сейчас команда `jokes:fetch` запланирована каждые 5 минут:

```php
Schedule::command('jokes:fetch')->everyFiveMinutes()->withoutOverlapping(10);
```

## Консольная Команда

Ручной запуск:

```bash
docker compose exec app php artisan jokes:fetch
```

Команда делает один запрос к внешнему API, сохраняет одну запись в БД и завершается. Повторный запуск каждые 5 минут делает именно Laravel Scheduler.

## API

Базовый URL:

```text
http://localhost:8877
```

Получить список:

```http
GET /jokes
Accept: application/json
```

Фильтры передаются в query:

```text
external_id
type
setup
punchline
fetched_from
fetched_to
created_from
created_to
per_page
page
```

Примеры:

```text
http://localhost:8877/jokes
http://localhost:8877/jokes?type=general
http://localhost:8877/jokes?setup=developer
http://localhost:8877/jokes?punchline=production
http://localhost:8877/jokes?external_id=42
http://localhost:8877/jokes?fetched_from=2026-05-20&fetched_to=2026-05-21
http://localhost:8877/jokes?per_page=5&page=1
```

## Swagger И Postman

Swagger UI:

```text
http://localhost:8088
```

OpenAPI-файл:

```text
docs/openapi.yaml
```

Postman-коллекция:

```text
docs/postman_collection.json
```

## Проверки

Тесты:

```bash
docker compose exec app php artisan test
```

Форматирование:

```bash
docker compose exec app ./vendor/bin/pint --test
```
