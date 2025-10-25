# Contributing to Hunting Tours Booking Module

Спасибо за ваш интерес к проекту! 🎉

## 📋 Содержание

- [Code of Conduct](#code-of-conduct)
- [Как помочь проекту](#как-помочь-проекту)
- [Процесс разработки](#процесс-разработки)
- [Стандарты кода](#стандарты-кода)
- [Тестирование](#тестирование)
- [Документация](#документация)

## Code of Conduct

Этот проект придерживается [Contributor Covenant Code of Conduct](CODE_OF_CONDUCT.md). Участвуя в проекте, вы соглашаетесь соблюдать его условия.

## Как помочь проекту

Есть много способов внести вклад:

- 🐛 Сообщить о баге
- 💡 Предложить новую функцию
- 📝 Улучшить документацию
- 🔧 Исправить баг
- ✨ Добавить новую функцию
- ✅ Написать тесты

## Процесс разработки

### 1. Fork и клонирование

```bash
# Fork проекта через GitHub UI
# Затем клонируйте ваш fork
git clone https://github.com/shuldeshoff/huntpro.git
cd huntpro
```

### 2. Создание ветки

```bash
# Создайте ветку от main
git checkout -b feature/your-feature-name

# Или для исправления бага
git checkout -b fix/bug-description
```

**Именование веток:**
- `feature/` - новая функция
- `fix/` - исправление бага
- `docs/` - изменения в документации
- `refactor/` - рефакторинг кода
- `test/` - добавление тестов

### 3. Разработка

```bash
# Установите зависимости
composer install

# Настройте окружение
cp .env.example .env
php artisan key:generate

# Запустите миграции
php artisan migrate

# Запустите тесты
php artisan test
```

### 4. Коммиты

Используйте понятные commit messages:

```bash
# Хорошие примеры:
git commit -m "feat: add guide availability calendar"
git commit -m "fix: resolve booking date conflict validation"
git commit -m "docs: update API examples with new endpoints"
git commit -m "test: add unit tests for Guide model"

# Плохие примеры:
git commit -m "updates"
git commit -m "fixed stuff"
git commit -m "changes"
```

**Формат commit message:**
```
<type>: <subject>

<body> (опционально)

<footer> (опционально)
```

**Types:**
- `feat` - новая функция
- `fix` - исправление бага
- `docs` - изменения в документации
- `style` - форматирование кода
- `refactor` - рефакторинг
- `test` - добавление тестов
- `chore` - обновление зависимостей, конфигурации

### 5. Тестирование

**Перед созданием PR убедитесь:**

```bash
# Все тесты проходят
php artisan test

# Нет ошибок линтера (если используется Pint)
./vendor/bin/pint --test

# Код соответствует стандартам
composer check-style
```

### 6. Push и Pull Request

```bash
# Push в ваш fork
git push origin feature/your-feature-name
```

Затем создайте Pull Request через GitHub UI.

## Стандарты кода

### PSR-12

Код должен соответствовать [PSR-12 coding standard](https://www.php-fig.org/psr/psr-12/).

### Laravel Best Practices

- Используйте Form Requests для валидации
- Используйте API Resources для форматирования
- Используйте Eloquent Scopes для переиспользуемых запросов
- Добавляйте type hints для всех параметров и возвращаемых значений
- Следуйте принципам SOLID

### Примеры

**✅ Хорошо:**

```php
public function store(StoreHuntingBookingRequest $request): JsonResponse
{
    $validated = $request->validated();
    $booking = HuntingBooking::create($validated);
    
    return response()->json(
        new HuntingBookingResource($booking),
        201
    );
}
```

**❌ Плохо:**

```php
public function store(Request $request)
{
    $booking = new HuntingBooking();
    $booking->tour_name = $request->tour_name;
    $booking->save();
    
    return $booking;
}
```

## Тестирование

### Требования к тестам

- Все новые функции должны иметь тесты
- Все исправления багов должны включать регрессионный тест
- Покрытие тестами должно оставаться > 80%

### Типы тестов

**Feature Tests** - для API endpoints:

```php
public function test_can_create_booking(): void
{
    $guide = Guide::factory()->create();
    
    $response = $this->postJson('/api/v1/bookings', [
        'tour_name' => 'Elk Hunting',
        'guide_id' => $guide->id,
        // ...
    ]);
    
    $response->assertStatus(201);
}
```

**Unit Tests** - для бизнес-логики:

```php
public function test_guide_is_available_on_free_date(): void
{
    $guide = Guide::factory()->create();
    
    $isAvailable = $guide->isAvailableOn('2024-12-25');
    
    $this->assertTrue($isAvailable);
}
```

### Запуск тестов

```bash
# Все тесты
php artisan test

# Конкретный файл
php artisan test tests/Feature/GuideApiTest.php

# Конкретный тест
php artisan test --filter test_can_create_booking

# С покрытием
php artisan test --coverage
```

## Документация

### Требования

- Все public методы должны иметь PHPDoc
- Новые функции должны быть задокументированы в README
- API изменения должны быть отражены в API_EXAMPLES.md

### Пример PHPDoc

```php
/**
 * Check if guide is available on a specific date.
 *
 * @param string $date Date in Y-m-d format
 * @return bool True if available, false otherwise
 */
public function isAvailableOn(string $date): bool
{
    return !$this->bookings()
        ->where('date', $date)
        ->exists();
}
```

## Pull Request Process

### Чек-лист перед созданием PR:

- [ ] Код соответствует стандартам проекта
- [ ] Все тесты проходят
- [ ] Добавлены новые тесты для новой функциональности
- [ ] Документация обновлена
- [ ] Нет конфликтов с main веткой
- [ ] Commit messages понятные и информативные

### Шаблон Pull Request

```markdown
## Описание
Краткое описание изменений

## Тип изменений
- [ ] Bug fix
- [ ] New feature
- [ ] Breaking change
- [ ] Documentation update

## Чек-лист
- [ ] Код протестирован
- [ ] Добавлены новые тесты
- [ ] Документация обновлена
- [ ] Нет breaking changes
- [ ] Все тесты проходят

## Связанные issues
Closes #123
```

## Вопросы?

Если у вас есть вопросы:

- 📖 Прочитайте [документацию](README.md)
- 💬 Создайте [Discussion](https://github.com/shuldeshoff/huntpro/discussions)
- 📧 Напишите на email: shuldeshoff@mail.ru

---

## Благодарности

Спасибо всем, кто вносит вклад в проект! 🙏

Каждый вклад ценен, будь то код, документация, или просто звезда на GitHub! ⭐

