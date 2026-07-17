# Contact API

REST API обрабатывает форму обратной связи, сохраняет обращения, отправляет email-уведомления и возвращает метрики.

## Endpoints

| Method | Path | Description |
| --- | --- | --- |
| `POST` | `/api/contact` | Создать обращение из формы |
| `GET` | `/api/metrics` | Получить статистику обращений |

OpenAPI-спецификация: [openapi.yaml](openapi.yaml).

## Environment

```env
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

`DEEPSEEK_API_KEY` не обязателен для работоспособности формы. Если ключ не задан или DeepSeek недоступен, API использует fallback-анализ:

- `sentiment`: `neutral`
- `category`: `other`
- `auto_reply`: базовый ответ пользователю
- `ai_available`: `false`

## POST /api/contact

Создает обращение, выполняет AI-анализ комментария, отправляет письмо владельцу сайта и копию пользователю.

### Request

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

Поля:

| Field | Type | Rules |
| --- | --- | --- |
| `name` | string | required, min 2, max 120 |
| `phone` | string | required, `phone:RU` |
| `email` | string | required, valid email, max 190 |
| `comment` | string | required, min 10, max 5000 |

Для совместимости backend также принимает старые имена полей:

- `tel` вместо `phone`
- `message` вместо `comment`

### Success Response

Status: `201 Created`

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

`sentiment`:

- `positive`
- `neutral`
- `negative`

`category`:

- `website`
- `app`
- `support`
- `pricing`
- `partnership`
- `other`

### Validation Error

Status: `422 Unprocessable Entity`

```json
{
  "message": "Комментарий должен содержать минимум 10 символов.",
  "errors": {
    "comment": [
      "Комментарий должен содержать минимум 10 символов."
    ]
  }
}
```

### Rate Limit

Status: `429 Too Many Requests`

Лимит считается по IP-адресу через Laravel cache. При текущем `CACHE_STORE=database` попытки хранятся в таблице `cache`.

```json
{
  "message": "Слишком много запросов. Попробуйте позже."
}
```

Headers:

| Header | Description |
| --- | --- |
| `Retry-After` | Через сколько секунд можно повторить запрос |
| `X-RateLimit-Reset` | Unix timestamp сброса лимита |

### Email Error

Status: `502 Bad Gateway`

```json
{
  "message": "Обращение сохранено, но email-уведомление не отправлено."
}
```

### Server Error

Status: `500 Internal Server Error`

```json
{
  "message": "Не удалось обработать обращение."
}
```

## GET /api/metrics

Возвращает агрегированную статистику по обращениям.

### Request

```bash
curl http://localhost/api/metrics \
  -H "Accept: application/json"
```

### Response

Status: `200 OK`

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

## Logging

Все запросы к `/api/contact` и `/api/metrics` логируются middleware в отдельный канал:

```text
storage/logs/contact-requests-YYYY-MM-DD.log
```

Лог содержит метод, путь, IP, user agent, HTTP-статус, длительность и payload без секретных полей.

## Architecture

Основные файлы:

| Layer | Files |
| --- | --- |
| Controllers | `app/Http/Controllers/Api/ContactController.php`, `app/Http/Controllers/Api/MetricsController.php` |
| Requests | `app/Http/Requests/StoreContactRequest.php` |
| Services | `app/Services/ContactService.php`, `app/Services/DeepSeekContactAnalysisService.php` |
| Repositories | `app/Repositories/ContactRequestRepository.php` |
| Handlers | `app/Handlers/ContactRateLimitHandler.php`, `app/Handlers/ContactMailHandler.php` |
| Mail | `app/Mail/OwnerContactNotification.php`, `app/Mail/UserContactCopy.php` |
| Model | `app/Models/ContactRequest.php` |
