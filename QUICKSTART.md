# Quick Start Guide

Быстрое руководство по установке и запуску модуля бронирования охотничьих туров.

## Предварительные требования

- PHP 8.1 или выше
- Composer
- База данных (MySQL, PostgreSQL или SQLite)
- Laravel 10.x или 11.x

## Установка

### 1. Если это отдельный модуль для существующего Laravel-проекта

Скопируйте файлы модуля в ваш Laravel-проект:

```bash
# Скопируйте файлы в соответствующие директории
cp -r app/* /path/to/your/laravel/app/
cp -r database/* /path/to/your/laravel/database/
cp -r routes/api.php /path/to/your/laravel/routes/
cp -r tests/* /path/to/your/laravel/tests/
```

### 2. Если это новый Laravel-проект

```bash
# Создайте новый Laravel-проект (если нужно)
composer create-project laravel/laravel hunting-tours-api

# Перейдите в директорию проекта
cd hunting-tours-api

# Скопируйте файлы модуля в проект
# (или клонируйте/скопируйте файлы вручную)
```

## Настройка

### 1. Настройка базы данных

Откройте `.env` и настройте подключение к базе данных:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hunting_tours
DB_USERNAME=root
DB_PASSWORD=
```

Для быстрого старта можно использовать SQLite:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite
```

Создайте файл базы данных SQLite:

```bash
touch database/database.sqlite
```

### 2. Запуск миграций

```bash
php artisan migrate
```

### 3. Наполнение тестовыми данными (опционально)

```bash
php artisan db:seed --class=GuideSeeder
```

Это создаст несколько гидов для тестирования.

## Запуск приложения

### Локальный сервер разработки

```bash
php artisan serve
```

Приложение будет доступно по адресу: `http://localhost:8000`

### Проверка работоспособности

Проверьте API эндпоинт:

```bash
curl http://localhost:8000/api/v1/guides
```

Ожидаемый ответ:

```json
{
  "data": [
    {
      "id": 1,
      "name": "Иван Петров",
      "experience_years": 15,
      "is_active": true,
      "created_at": "2024-01-01T00:00:00.000000Z"
    }
  ]
}
```

## Тестирование

### Запуск всех тестов

```bash
php artisan test
```

### Запуск с подробным выводом

```bash
php artisan test --parallel
```

### Запуск конкретного теста

```bash
php artisan test --filter GuideApiTest
```

## Примеры использования API

### 1. Получить список активных гидов

```bash
curl -X GET http://localhost:8000/api/v1/guides \
  -H "Accept: application/json"
```

### 2. Получить гидов с минимальным опытом 10 лет

```bash
curl -X GET "http://localhost:8000/api/v1/guides?min_experience=10" \
  -H "Accept: application/json"
```

### 3. Создать бронирование

```bash
curl -X POST http://localhost:8000/api/v1/bookings \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "tour_name": "Elk Hunting Adventure",
    "hunter_name": "John Doe",
    "guide_id": 1,
    "date": "2024-12-25",
    "participants_count": 5
  }'
```

## Структура проекта

```
Laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── GuideController.php
│   │   │       └── HuntingBookingController.php
│   │   ├── Requests/
│   │   │   └── StoreHuntingBookingRequest.php
│   │   └── Resources/
│   │       ├── GuideResource.php
│   │       └── HuntingBookingResource.php
│   └── Models/
│       ├── Guide.php
│       └── HuntingBooking.php
├── database/
│   ├── factories/
│   │   ├── GuideFactory.php
│   │   └── HuntingBookingFactory.php
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_guides_table.php
│   │   └── 2024_01_01_000002_create_hunting_bookings_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── GuideSeeder.php
├── routes/
│   └── api.php
├── tests/
│   ├── Feature/
│   │   ├── GuideApiTest.php
│   │   └── HuntingBookingApiTest.php
│   └── Unit/
│       └── GuideTest.php
├── API_EXAMPLES.md
├── README.md
└── QUICKSTART.md (this file)
```

## API Endpoints

| Метод | Endpoint | Описание |
|-------|----------|----------|
| GET | `/api/v1/guides` | Получить список активных гидов |
| GET | `/api/v1/guides?min_experience=N` | Фильтр гидов по минимальному опыту |
| POST | `/api/v1/bookings` | Создать новое бронирование |

## Бизнес-правила

1. **Гид может иметь только одно бронирование на одну дату**
2. **Максимум 10 участников на одно бронирование**
3. **Можно бронировать только на текущую или будущую дату**
4. **Только активные гиды (`is_active = true`) доступны для бронирования**

## Troubleshooting

### Проблема: Миграции не запускаются

**Решение:**
```bash
# Проверьте подключение к базе данных
php artisan migrate:status

# Откатите и запустите заново
php artisan migrate:fresh
```

### Проблема: Тесты падают с ошибкой базы данных

**Решение:**
Убедитесь, что в `phpunit.xml` настроена тестовая база данных:

```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

### Проблема: 404 ошибка при обращении к API

**Решение:**
Проверьте, что маршруты зарегистрированы:

```bash
php artisan route:list --path=api
```

Должны быть видны маршруты:
- `GET api/v1/guides`
- `POST api/v1/bookings`

## Следующие шаги

1. Прочитайте [README.md](README.md) для полной документации
2. Изучите [API_EXAMPLES.md](API_EXAMPLES.md) для примеров использования
3. Запустите тесты для проверки функционала
4. Начните разработку дополнительных функций

## Полезные команды

```bash
# Очистить кэш
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Пересоздать базу данных с тестовыми данными
php artisan migrate:fresh --seed

# Запустить тесты с покрытием
php artisan test --coverage

# Форматирование кода (если установлен Laravel Pint)
./vendor/bin/pint
```

## Дополнительная помощь

- 📖 [Laravel Documentation](https://laravel.com/docs)
- 💬 [Laravel Community](https://laracasts.com/discuss)
- 🐛 [Report Issues](https://github.com/your-repo/issues)

---

**Готово!** Теперь вы можете начать использовать модуль бронирования охотничьих туров. 🎯

