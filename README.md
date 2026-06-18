# Country API Documentation

## Огляд проекту

Цей проект реалізує REST API для управління країнами (CRUD операції) використовуючи два популярні PHP фреймворки:
- **Laravel** - сучасний, інтуїтивний фреймворк
- **Symfony** - потужний, гнучкий фреймворк

## Структура даних

### Таблиця countries

| Поле | Тип | Опис |
|------|-----|------|
| id | INT | Первинний ключ (автоінкремент) |
| name | VARCHAR(255) | Назва країни (унікальна) |
| code | VARCHAR(3) | ISO код країни (унікальна) |
| capital | VARCHAR(255) | Столиця країни |
| population | INT | Населення (опціонально) |
| created_at | DATETIME | Дата створення |
| updated_at | DATETIME | Дата останньої зміни |

## API Endpoints

### 1. Get All Countries (GET)

**Endpoint:** `GET /api/countries`

**Опис:** Отримати список всіх країн

**cURL приклад:**
```bash
curl -X GET http://localhost:8000/api/countries \
  -H "Accept: application/json"
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Ukraine",
      "code": "UKR",
      "capital": "Kyiv",
      "population": 38000000,
      "created_at": "2024-06-16T12:00:00.000000Z",
      "updated_at": "2024-06-16T12:00:00.000000Z"
    },
    {
      "id": 2,
      "name": "Poland",
      "code": "POL",
      "capital": "Warsaw",
      "population": 37800000,
      "created_at": "2024-06-16T12:01:00.000000Z",
      "updated_at": "2024-06-16T12:01:00.000000Z"
    }
  ],
  "count": 2
}
```

---

### 2. Get Country by ID (GET)

**Endpoint:** `GET /api/countries/{id}`

**Параметри:**
- `id` (required, integer) - ID країни

**cURL приклад:**
```bash
curl -X GET http://localhost:8000/api/countries/1 \
  -H "Accept: application/json"
```

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Ukraine",
    "code": "UKR",
    "capital": "Kyiv",
    "population": 38000000,
    "created_at": "2024-06-16T12:00:00.000000Z",
    "updated_at": "2024-06-16T12:00:00.000000Z"
  }
}
```

**Response (404 Not Found):**
```json
{
  "success": false,
  "message": "Country not found"
}
```

---

### 3. Create Country (POST)

**Endpoint:** `POST /api/countries`

**Обов'язкові поля:**
- `name` (string, max: 255) - Назва країни
- `code` (string, length: 3) - ISO код країни
- `capital` (string, max: 255) - Столиця

**Опціональні поля:**
- `population` (integer, min: 0) - Населення

**cURL приклад:**
```bash
curl -X POST http://localhost:8000/api/countries \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Ukraine",
    "code": "UKR",
    "capital": "Kyiv",
    "population": 38000000
  }'
```

**Request Body:**
```json
{
  "name": "Ukraine",
  "code": "UKR",
  "capital": "Kyiv",
  "population": 38000000
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Country created successfully",
  "data": {
    "id": 1,
    "name": "Ukraine",
    "code": "UKR",
    "capital": "Kyiv",
    "population": 38000000,
    "created_at": "2024-06-16T12:00:00.000000Z",
    "updated_at": "2024-06-16T12:00:00.000000Z"
  }
}
```

**Response (422 Unprocessable Entity) - Validation Error:**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "name": ["The name field is required"],
    "code": ["The code must be 3 characters"],
    "capital": ["The capital field is required"]
  }
}
```

---

### 4. Update Country (PATCH)

**Endpoint:** `PATCH /api/countries/{id}`

**Параметри:**
- `id` (required, integer) - ID країни

**Поля, які можна оновлювати (всі опціональні):**
- `name` (string, max: 255)
- `code` (string, length: 3)
- `capital` (string, max: 255)
- `population` (integer, min: 0)

**cURL приклад:**
```bash
curl -X PATCH http://localhost:8000/api/countries/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "population": 40000000
  }'
```

**Request Body (можна оновити як одне поле, так і всі):**
```json
{
  "population": 40000000
}
```

або

```json
{
  "name": "Ukraine Updated",
  "code": "UKR",
  "capital": "Kyiv",
  "population": 40000000
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Country updated successfully",
  "data": {
    "id": 1,
    "name": "Ukraine",
    "code": "UKR",
    "capital": "Kyiv",
    "population": 40000000,
    "created_at": "2024-06-16T12:00:00.000000Z",
    "updated_at": "2024-06-16T12:30:00.000000Z"
  }
}
```

**Response (404 Not Found):**
```json
{
  "success": false,
  "message": "Country not found"
}
```

---

### 5. Delete Country (DELETE)

**Endpoint:** `DELETE /api/countries/{id}`

**Параметри:**
- `id` (required, integer) - ID країни

**cURL приклад:**
```bash
curl -X DELETE http://localhost:8000/api/countries/1 \
  -H "Accept: application/json"
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Country deleted successfully",
  "data": {
    "id": 1,
    "name": "Ukraine",
    "code": "UKR",
    "capital": "Kyiv",
    "population": 38000000,
    "created_at": "2024-06-16T12:00:00.000000Z",
    "updated_at": "2024-06-16T12:00:00.000000Z"
  }
}
```

**Response (404 Not Found):**
```json
{
  "success": false,
  "message": "Country not found"
}
```

---

## Codes HTTP Статусів

| Код | Опис |
|-----|------|
| 200 | OK - Успішний запит |
| 201 | Created - Ресурс успішно створений |
| 400 | Bad Request - Неправильний запит |
| 404 | Not Found - Ресурс не знайдено |
| 422 | Unprocessable Entity - Помилка валідації |
| 500 | Internal Server Error - Серверна помилка |

---

## Установка та запуск

### Laravel

```bash
# 1. Перейти у папку Laravel
cd laravel

# 2. Встановити залежності
composer install

# 3. Скопіювати конфіг
cp .env.example .env

# 4. Генерувати ключ
php artisan key:generate

# 5. Запустити міграції
php artisan migrate

# 6. Запустити сервер
php artisan serve
# Буде доступно на http://localhost:8000
```

### Symfony

```bash
# 1. Перейти у папку Symfony
cd symfony

# 2. Встановити залежності
composer install

# 3. Налаштувати базу даних у .env
# DATABASE_URL="mysql://user:password@127.0.0.1:3306/database_name"

# 4. Створити базу даних
php bin/console doctrine:database:create

# 5. Запустити міграції
php bin/console doctrine:migrations:migrate

# 6. Запустити сервер
php bin/console server:run
# або
symfony serve
# Буде доступно на http://localhost:8000
```

---

## Тестування у Postman

1. Завантажте Postman Collections з файлів:
   - `postman_laravel_collection.json` - для Laravel
   - `postman_symfony_collection.json` - для Symfony

2. Імпортуйте колекцію у Postman (File → Import)

3. Переконайтеся, що сервер запущений на `http://localhost:8000`

4. Скористайтеся готовими запитами для тестування всіх операцій

---

## Приклади використання

### JavaScript (Fetch API)

**Get all countries:**
```javascript
fetch('http://localhost:8000/api/countries')
  .then(res => res.json())
  .then(data => console.log(data));
```

**Create country:**
```javascript
fetch('http://localhost:8000/api/countries', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    name: 'Ukraine',
    code: 'UKR',
    capital: 'Kyiv',
    population: 38000000
  })
})
.then(res => res.json())
.then(data => console.log(data));
```

**Update country:**
```javascript
fetch('http://localhost:8000/api/countries/1', {
  method: 'PATCH',
  headers: {
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    population: 40000000
  })
})
.then(res => res.json())
.then(data => console.log(data));
```

**Delete country:**
```javascript
fetch('http://localhost:8000/api/countries/1', {
  method: 'DELETE'
})
.then(res => res.json())
.then(data => console.log(data));
```

### Python (Requests)

```python
import requests

BASE_URL = 'http://localhost:8000/api/countries'

# Get all
response = requests.get(BASE_URL)
print(response.json())

# Get by ID
response = requests.get(f'{BASE_URL}/1')
print(response.json())

# Create
data = {
    'name': 'Ukraine',
    'code': 'UKR',
    'capital': 'Kyiv',
    'population': 38000000
}
response = requests.post(BASE_URL, json=data)
print(response.json())

# Update
data = {'population': 40000000}
response = requests.patch(f'{BASE_URL}/1', json=data)
print(response.json())

# Delete
response = requests.delete(f'{BASE_URL}/1')
print(response.json())
```

---

## Структура папок

```
frameworks/
├── laravel/
│   ├── app/
│   │   ├── Models/
│   │   │   └── Country.php
│   │   └── Http/
│   │       └── Controllers/
│   │           └── Api/
│   │               └── CountryController.php
│   ├── database/
│   │   └── migrations/
│   │       └── xxxx_xx_xx_create_countries_table.php
│   ├── routes/
│   │   └── api.php
│   └── ...
├── symfony/
│   ├── src/
│   │   ├── Entity/
│   │   │   └── Country.php
│   │   ├── Repository/
│   │   │   └── CountryRepository.php
│   │   └── Controller/
│   │       └── Api/
│   │           └── CountryController.php
│   ├── migrations/
│   └── ...
├── postman_laravel_collection.json
├── postman_symfony_collection.json
└── README.md
```

---

## Важні зауваження

1. **Валідація:** Поля `name` та `code` мають бути унікальні. Система повертатиме помилку 422, якщо ви спробуєте додати дублікат.

2. **Пароль:** Код 3 символи (наприклад, UKR, POL, FRA).

3. **Population:** Це опціональне поле, можна не передавати при створенні.

4. **Timestamps:** Laravel та Symfony автоматично керують `created_at` та `updated_at`.

5. **JSON Response:** Всі відповіді повертаються у форматі JSON з полем `success` для зручності.

---

## Контроль помилок

Система обробляє наступні сценарії:

- ✅ Успішне створення/отримання/оновлення/видалення
- ✅ Валідація полів (обов'язкові, формат, довжина)
- ✅ Унікальність імені та коду
- ✅ Ресурс не знайдено (404)
- ✅ Помилки серверу (500)

Всі помилки повертаються з відповідним HTTP кодом та описом.

---

## Додаткові ресурси

- [Laravel Documentation](https://laravel.com/docs)
- [Symfony Documentation](https://symfony.com/doc)
- [RESTful API Best Practices](https://restfulapi.net)
- [HTTP Status Codes](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status)

---

**Версія:** 1.0  
**Дата:** 2024-06-16
