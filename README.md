# 🏹 Hunting Tours Booking Module

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-10%20%7C%2011-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Tests](https://img.shields.io/badge/Tests-17%20Passing-success?style=for-the-badge&logo=github-actions&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

**Модуль бронирования охотничьих туров для BookingCore**

*Простое и эффективное решение для управления бронированиями с назначением гидов*

[Документация](#-документация) •
[Установка](#-установка) •
[API](#-api-endpoints) •
[Тесты](#-тестирование) •
[Интеграция](#-интеграция-в-bookingcore)

</div>

---

## 📋 Содержание

- [Функционал](#-функционал)
- [Требования](#-требования)
- [Установка](#-установка)
- [API Endpoints](#-api-endpoints)
- [Тестирование](#-тестирование)
- [Интеграция в BookingCore](#-интеграция-в-bookingcore)
- [Архитектура](#-архитектура)
- [Документация](#-документация)
- [Contributing](#-contributing)
- [Лицензия](#-лицензия)

---

## ✨ Функционал

<table>
<tr>
<td width="50%">

### Реализовано ✅

- ✅ Управление гидами (опыт, статус)
- ✅ Бронирование туров с гидом
- ✅ Проверка доступности гида
- ✅ Валидация бизнес-правил
- ✅ RESTful API
- ✅ Фильтрация по опыту
- ✅ Полное тестовое покрытие

</td>
<td width="50%">

### Технологии 🛠️

- **Backend:** Laravel 10/11
- **Database:** MySQL/PostgreSQL/SQLite
- **Testing:** PHPUnit
- **API:** RESTful JSON API
- **Validation:** Form Requests
- **ORM:** Eloquent

</td>
</tr>
</table>

### Бизнес-правила

| Правило | Описание |
|---------|----------|
| 🗓️ Уникальность | Один гид = одно бронирование в день |
| 👥 Лимит участников | Максимум 10 человек на тур |
| 📅 Валидация дат | Только текущая или будущая дата |
| ✅ Активность | Бронировать можно только активных гидов |

---

## 📦 Требования

```json
{
  "php": ">=8.1",
  "laravel/framework": "^10.0 || ^11.0",
  "database": "MySQL 8.0+ | PostgreSQL 13+ | SQLite 3.35+"
}
```

---

## 🚀 Установка

### Быстрый старт

```bash
# 1. Клонируйте репозиторий
git clone https://github.com/shuldeshoff/huntpro.git
cd huntpro

# 2. Установите зависимости
composer install

# 3. Настройте окружение
cp .env.example .env
php artisan key:generate

# 4. Настройте базу данных в .env
DB_CONNECTION=mysql
DB_DATABASE=hunting_tours

# 5. Запустите миграции
php artisan migrate

# 6. (Опционально) Добавьте тестовые данные
php artisan db:seed --class=GuideSeeder

# 7. Запустите сервер
php artisan serve
```

### Для существующего Laravel проекта

```bash
# Скопируйте файлы в ваш проект
cp -r app/* /path/to/your/laravel/app/
cp -r database/* /path/to/your/laravel/database/
cp -r routes/api.php /path/to/your/laravel/routes/
cp -r tests/* /path/to/your/laravel/tests/

# Запустите миграции
php artisan migrate
```

📖 **Подробная инструкция:** [QUICKSTART.md](QUICKSTART.md)

---

## 🎯 API Endpoints

### 📑 Получить список гидов

```http
GET /api/v1/guides
```

**Query Parameters:**
- `min_experience` (optional) - Минимальный опыт в годах

**Response 200:**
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

### 📝 Создать бронирование

```http
POST /api/v1/bookings
Content-Type: application/json
```

**Request Body:**
```json
{
  "tour_name": "Elk Hunting Adventure",
  "hunter_name": "John Doe",
  "guide_id": 1,
  "date": "2024-12-25",
  "participants_count": 5
}
```

**Response 201:**
```json
{
  "data": {
    "id": 1,
    "tour_name": "Elk Hunting Adventure",
    "hunter_name": "John Doe",
    "guide_id": 1,
    "guide": { ... },
    "date": "2024-12-25",
    "participants_count": 5,
    "created_at": "2024-01-15T10:30:00.000000Z"
  }
}
```

**Error Responses:**

| Code | Description |
|------|-------------|
| 400 | Bad Request (неактивный гид) |
| 404 | Not Found (гид не найден) |
| 422 | Validation Error (конфликт дат, лимиты) |

📖 **Больше примеров:** [API_EXAMPLES.md](API_EXAMPLES.md)

---

## 🧪 Тестирование

```bash
# Запустить все тесты
php artisan test

# Запустить с покрытием
php artisan test --coverage

# Запустить конкретный тест
php artisan test --filter GuideApiTest
```

### Покрытие тестами

<table>
<tr>
<th>Feature Tests</th>
<th>Unit Tests</th>
</tr>
<tr>
<td>

- ✅ Получение активных гидов
- ✅ Фильтрация по опыту
- ✅ Сортировка по опыту
- ✅ Создание бронирования
- ✅ Конфликт дат
- ✅ Валидация лимитов
- ✅ Валидация полей
- ✅ Проверка неактивных гидов

</td>
<td>

- ✅ Relationships
- ✅ isAvailableOn()
- ✅ Scope active()
- ✅ Scope minExperience()
- ✅ Type casting
- ✅ Business logic

</td>
</tr>
</table>

**Всего:** 17 тестов ✅

---

## 🔌 Интеграция в BookingCore

### Модульная структура

```
Modules/HuntingTours/
├── Config/
│   └── config.php
├── Database/
│   ├── Migrations/
│   └── Factories/
├── Models/
│   ├── Guide.php
│   └── HuntingBooking.php
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   └── Resources/
├── Routes/
│   └── api.php
├── Tests/
│   ├── Feature/
│   └── Unit/
└── Providers/
    └── HuntingToursServiceProvider.php
```

### Service Provider

```php
<?php

namespace Modules\HuntingTours\Providers;

use Illuminate\Support\ServiceProvider;

class HuntingToursServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');
        
        $this->publishes([
            __DIR__ . '/../Config/config.php' => config_path('hunting-tours.php'),
        ], 'config');
    }

    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../Config/config.php',
            'hunting-tours'
        );
    }
}
```

### Интеграция с событиями

```php
// После создания бронирования
event(new HuntingBookingCreated($booking));

// Listener для уведомлений
class SendBookingNotification
{
    public function handle(HuntingBookingCreated $event)
    {
        $event->booking->guide->notify(new NewBookingNotification($event->booking));
    }
}
```

📖 **Подробное описание:** [README.md - Интеграция](README.md#интеграция-в-bookingcore)

---

## 🏗️ Архитектура

### Многоуровневая архитектура

```
┌─────────────────────────────────────────┐
│   API Layer (Routes + Controllers)      │
├─────────────────────────────────────────┤
│   Validation Layer (Form Requests)      │
├─────────────────────────────────────────┤
│   Business Logic Layer (Models)         │
├─────────────────────────────────────────┤
│   Presentation Layer (Resources)        │
├─────────────────────────────────────────┤
│   Data Layer (Database + Eloquent)      │
└─────────────────────────────────────────┘
```

### Принципы разработки

- ✅ **SOLID** - все компоненты следуют принципам SOLID
- ✅ **DRY** - нет дублирования кода
- ✅ **KISS** - простота и понятность
- ✅ **Clean Code** - читаемый и поддерживаемый код

### Laravel Best Practices

| Practice | Implementation |
|----------|----------------|
| Form Requests | `StoreHuntingBookingRequest` |
| API Resources | `GuideResource`, `HuntingBookingResource` |
| Eloquent Scopes | `active()`, `minExperience()` |
| Relationships | `hasMany`, `belongsTo` |
| Factories | `GuideFactory`, `HuntingBookingFactory` |
| Type Hints | 100% типизация |

📖 **Подробное описание:** [ARCHITECTURE.md](ARCHITECTURE.md)

---

## 📚 Документация

| Документ | Описание |
|----------|----------|
| [📘 README.md](README.md) | Главная документация |
| [🚀 QUICKSTART.md](QUICKSTART.md) | Быстрый старт |
| [📖 API_EXAMPLES.md](API_EXAMPLES.md) | Примеры API запросов |
| [🏗️ ARCHITECTURE.md](ARCHITECTURE.md) | Архитектура проекта |
| [📊 PROJECT_OVERVIEW.md](PROJECT_OVERVIEW.md) | Обзор проекта |
| [✅ CHECKLIST.md](CHECKLIST.md) | Чек-лист выполнения |
| [📄 SUMMARY.md](SUMMARY.md) | Итоговый summary |

---

## 📈 Статистика проекта

<div align="center">

| Метрика | Значение |
|---------|----------|
| 📁 Всего файлов | 25 |
| 💻 PHP файлов | 19 |
| 📚 MD файлов | 6 |
| 🧪 Тестов | 17 ✅ |
| 🎯 API Endpoints | 2 |
| 📊 Строк кода | ~1500+ |
| 📖 Строк документации | ~2000+ |

</div>

---

## 🛣️ Roadmap

### v1.0 (Текущая версия) ✅
- [x] Базовый функционал бронирования
- [x] API endpoints
- [x] Тестовое покрытие
- [x] Документация

### v1.1 (Планируется)
- [ ] Пагинация списка гидов
- [ ] Просмотр бронирований гида
- [ ] Отмена бронирований
- [ ] Soft deletes

### v2.0 (Будущее)
- [ ] Система уведомлений
- [ ] Рейтинг гидов
- [ ] Dashboard для гидов
- [ ] Календарь доступности

---

## 🤝 Contributing

Мы приветствуем ваш вклад в проект! Пожалуйста, следуйте этим шагам:

1. Fork проекта
2. Создайте feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit изменения (`git commit -m 'Add some AmazingFeature'`)
4. Push в branch (`git push origin feature/AmazingFeature`)
5. Откройте Pull Request

📖 Подробнее: [CONTRIBUTING.md](CONTRIBUTING.md)

---

## 🐛 Нашли баг?

Пожалуйста, [создайте issue](https://github.com/shuldeshoff/huntpro/issues/new) с подробным описанием проблемы.

---

## 📄 Лицензия

Этот проект лицензирован под MIT License - см. файл [LICENSE](LICENSE) для деталей.

---

## 👨‍💻 Автор

Разработано как тестовое задание для BookingCore

- **GitHub:** [@shuldeshoff](https://github.com/shuldeshoff)
- **Email:** shuldeshoff@mail.ru

---

## 🙏 Благодарности

- [Laravel](https://laravel.com) - за отличный фреймворк
- [PHPUnit](https://phpunit.de) - за testing framework
- BookingCore - за интересное задание

---

<div align="center">

**⭐ Если проект понравился, поставьте звезду! ⭐**

Made with ❤️ using Laravel

</div>

