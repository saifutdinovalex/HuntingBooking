# Hunting Booking Module for BookingCore

Модуль для управления бронированием охотничьих туров с гидами.

## Функциональность

- Управление гидами (активные/неактивные, опыт)
- Бронирование охотничьих туров
- Проверка доступности гидов на даты
- Ограничение количества участников (макс. 10)
- API для интеграции

## Установка

1. Добавить сервис-провайдер в `config/app.php`:

```php
'providers' => [
    // ...
    App\Providers\HuntingBookingServiceProvider::class,
],
```

2. Запустить миграции:

```
php artisan migrate
```

3. Запустить тесты:

```
php artisan test
```

API Endpoints
GET /api/guides

Получить список активных гидов с фильтрацией.

Параметры:

    min_experience - минимальный опыт в годах

    max_experience - максимальный опыт в годах

    search - поиск по имени гида

    per_page - количество записей на странице

Пример:

```
GET /api/guides?min_experience=3&search=john&per_page=10
```

POST /api/bookings

Создать новое бронирование.

Тело запроса:

```
{
    "tour_name": "Elk Hunting",
    "hunter_name": "John Doe", 
    "guide_id": 1,
    "date": "2024-12-01",
    "participants_count": 3
}
```