# Developer Presentation

Лендинг разработчика на Laravel с REST API для формы обратной связи. API валидирует обращения, сохраняет их в базу, отправляет email-уведомления, анализирует комментарий через DeepSeek и предоставляет статистику по обращениям.

## Как запустить проект

### Требования

- PHP 8.3+
- Composer
- SQLite или другая БД

### Установка

```bash
composer install
cp .env.example .env
php artisan key:generate
```

По умолчанию проект настроен на SQLite:

```env
DB_CONNECTION=sqlite
```

Примените миграции:

```bash
php artisan migrate
```

Запуск локального сервера:

```bash
php artisan serve
```

### Переменные окружения

Основные переменные для формы обратной связи:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

CONTACT_OWNER_EMAIL="hello@example.com"
CONTACT_RATE_LIMIT_MAX_ATTEMPTS=5
CONTACT_RATE_LIMIT_DECAY_SECONDS=60
CONTACT_LOG_LEVEL=info
CONTACT_LOG_DAYS=30

DEEPSEEK_API_KEY=
DEEPSEEK_BASE_URL=https://api.deepseek.com
DEEPSEEK_MODEL=deepseek-v4-flash
DEEPSEEK_TIMEOUT=12
DEEPSEEK_THINKING=true
DEEPSEEK_REASONING_EFFORT=high
```

Для реальной отправки писем нужно заменить `MAIL_MAILER=log` на SMTP/другой mail-драйвер и указать параметры почтового сервера.

После изменения `.env` сбросить кеш:

```bash
php artisan optimize:clear
```

## Стек технологий

### Backend

- PHP 8.3+
- Laravel 13
- SQLite для хранения данных
- `propaganistas/laravel-phone` для валидации российских телефонных номеров

### AI

- DeepSeek
- Модель по умолчанию: `deepseek-v4-flash`
- JSON-ответ AI используется для тональности, классификации и автоответа

## Архитектура

Основной поток обработки `POST /api/contact`:

1. `StoreContactRequest` нормализует и валидирует входные данные.
2. `ContactRateLimitHandler` проверяет лимит запросов по IP.
3. `ContactService` управляет бизнес-процессом обращения.
4. `DeepSeekContactAnalysisService` выполняет AI-анализ или возвращает fallback.
5. `ContactRequestRepository` сохраняет обращение и возвращает статистику.
6. `ContactMailHandler` отправляет письмо владельцу и копию пользователю.
7. `LogApiRequest` логирует API-запрос в отдельный файл.

В проекте реализован паттерн проектирования MVC, который разделяет приложение на три логически независимых компонента. Контроллеры сделаны тонкими, а бизнес-логика, интеграции были вынесены в отдельные сервисы.

В качестве серверного фреймворка был выбран Laravel, поскольку он предоставляет широкий набор готовых инструментов для разработки веб-приложений и позволяет реализовать масштабируемую архитектуру. Кроме того, выбор обусловлен наличием большого практического опыта работы с данным фреймворком.

Основной причиной выбора DeepSeek API стала его низкая стоимость по сравнению с большинством аналогичных сервисов.

## Реализация API

Подробная документация находится в:

- [docs/api.md](docs/api.md)
- [docs/openapi.yaml](docs/openapi.yaml)

OpenAPI-файл можно импортировать в Postman.

### POST /api/contact

Создает обращение из формы.

Пример запроса:

```bash
curl -X POST http://localhost/api/contact \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Сергей",
    "phone": "+7 999 123 45 67",
    "email": "client@example.com",
    "comment": "Нужен сайт-портфолио с формой обратной связи и базовой аналитикой."
  }'
```

Успешный ответ:

```json
{
    "message": "Обращение принято.",
    "data": {
        "id": 12,
        "sentiment": "neutral",
        "category": "website",
        "auto_reply": "Сергей, спасибо за обращение. Я получил сообщение и свяжусь с вами после изучения деталей.",
        "ai_available": true
    }
}
```

backend также принимает `tel` вместо `phone` и `message` вместо `comment`.

Ошибки:

- `422` - ошибка валидации
- `429` - превышен rate limit
- `500` - внутренняя ошибка обработки
- `502` - обращение сохранено, но email не отправлен

### GET /api/metrics

Возвращает статистику обращений.

```bash
curl http://localhost/api/metrics \
  -H "Accept: application/json"
```

Пример ответа:

```json
{
    "data": {
        "total": 25,
        "today": 3,
        "ai_unavailable": 2,
        "by_category": {
            "website": 12,
            "support": 4,
            "other": 9
        },
        "by_sentiment": {
            "positive": 8,
            "neutral": 15,
            "negative": 2
        },
        "latest": [
            {
                "id": 25,
                "name": "Сергей",
                "email": "client@example.com",
                "category": "website",
                "sentiment": "neutral",
                "ai_available": true,
                "created_at": "2026-07-17T08:30:00.000000Z"
            }
        ]
    }
}
```

## AI-интеграция

AI используется в `DeepSeekContactAnalysisService`.

Задачи AI:

- анализ тональности комментария;
- классификация обращения;
- генерация вежливого автоответа пользователю.

Запрос отправляется на:

```text
POST https://api.deepseek.com/chat/completions
```

Промпт system:

```text
Analyze a Russian contact form request. Return only valid JSON with keys: sentiment (positive|neutral|negative), category (website|app|support|pricing|partnership|other), auto_reply (polite Russian reply to the user, 2-4 sentences).
```

User-сообщение содержит JSON с полями:

```json
{
    "name": "Сергей",
    "phone": "+7 999 123 45 67",
    "email": "client@example.com",
    "comment": "Текст обращения"
}
```

Ожидаемый формат AI-ответа:

```json
{
    "sentiment": "neutral",
    "category": "website",
    "auto_reply": "Сергей, спасибо за обращение. Я получил сообщение и свяжусь с вами после изучения деталей."
}
```

### Fallback

Если `DEEPSEEK_API_KEY` не задан, API DeepSeek недоступен, вернул ошибку или невалидный JSON, сервис продолжает работать.

Fallback-значения:

```json
{
    "sentiment": "neutral",
    "category": "other",
    "ai_available": false
}
```

Автоответ в fallback генерируется локально:

```text
{name}, спасибо за обращение. Я получил сообщение и свяжусь с вами после изучения деталей.
```

## Что сделано с помощью AI

AI использовался как помощник при реализации и документировании следующих частей:

- генерация каркаса контроллеров, сервисов, репозитория;
- подготовка DeepSeek-интеграции;
- описание fallback-сценариев;
- генерация OpenAPI-спецификации;
- подготовка тестов для API;
- написание этого README.

## Хранение данных

### Обращения

Обращения хранятся в таблице `contact_requests`.

Миграция:

```text
database/migrations/2026_07_17_000000_create_contact_requests_table.php
```

Модель:

```text
app/Models/ContactRequest.php
```

Сохраняемые поля:

- имя;
- телефон;
- email;
- комментарий;
- тональность;
- категория;
- автоответ;
- доступность AI;
- ошибка AI, если была;
- IP;
- user agent;
- timestamps.

### Статистика

Статистика для `/api/metrics` считается по таблице `contact_requests`:

- общее количество обращений;
- обращения за сегодня;
- количество обращений без доступного AI;
- группировка по категориям;
- группировка по тональности;
- последние 10 обращений.

### Логи

API-запросы логируются в отдельный канал `contact_requests`.

Файл:

```text
storage/logs/contact-requests-YYYY-MM-DD.log
```

Логируются:

- HTTP-метод;
- path;
- IP;
- user agent;
- HTTP-статус;
- длительность обработки;
- payload без секретных полей;
- сообщение ошибки, если запрос завершился исключением.

### Rate limiting

Rate limiting реализован в:

```text
app/Handlers/ContactRateLimitHandler.php
```

Лимит применяется к `POST /api/contact` и считается по IP:

```text
contact:{ip}
```

Настройки:

```env
CONTACT_RATE_LIMIT_MAX_ATTEMPTS=5
CONTACT_RATE_LIMIT_DECAY_SECONDS=60
```

При текущей настройке `CACHE_STORE=database` счетчики лимита хранятся в таблице `cache`.

## Тесты

Запуск всех тестов:

```bash
php artisan test
```

Запуск тестов контактного API:

```bash
php artisan test --filter=ContactApiTest
```
