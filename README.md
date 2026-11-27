# Kinotower — админ-панель онлайн-кинотеатра (Laravel 12)

## Запуск (OSPanel, MySQL 8.4)
1. Создать базу `kinotower` (utf8mb4_unicode_ci) в MySQL-8.4.
2. `composer install`
3. `copy .env.example .env` и `php artisan key:generate`
4. В `.env` проверить: `DB_HOST=mysql-8.4`, `DB_DATABASE=kinotower`, `DB_USERNAME=root`, `DB_PASSWORD=`.
5. `php artisan migrate:fresh --seed`
6. `php artisan serve` → http://127.0.0.1:8000/admin

Вход в админку: **admin@kinotower.ru / admin123**

## Что сделано

### База данных и модели
- Миграции: genders, countries, categories, users (приведена к структуре задания), films, category_films, reviews, ratings, admins.
- Фабрики и сиды для genders, countries, categories, админ по умолчанию, демо-фильмы/пользователи/отзывы/оценки.
- Модели с отношениями, SoftDeletes (categories, users, films, reviews) и `$fillable`.

### Аутентификация
- Гард `admin` + провайдер `admins` (config/auth.php), модель `Admin` (Authenticatable).
- RouteServiceProvider, `routes/admin.php`, группа посредников `admin` в `bootstrap/app.php`.
- `AuthController`: index (форма входа), login (вход), logout (выход).

### Админка
| Раздел | Контроллер | Что умеет |
|---|---|---|
| Страны | `CountryController` (resource, без show) | список, добавление, изменение, удаление |
| Жанры | `CategoryController` (resource, без show) | список, добавление, изменение, удаление |
| Фильмы | `FilmController` (resource) | список с фильтром по стране/жанру и пагинацией, просмотр, добавление, изменение, удаление |
| Жанры фильма | `CategoryFilmController` (resource `films.categories`) | список жанров фильма, добавление жанра, удаление жанра у фильма |
| Пользователи | `UserController` | список (активные / удалённые / все), удаление, восстановление |
| Отзывы | `ReviewFilmController` | все отзывы и отзывы выбранного фильма, одобрение (`approved`), удаление |
| Оценки | `RatingFilmController` | все оценки и оценки выбранного фильма, удаление |

Шаблон — Bootstrap 5 в стиле AdminLTE, все стили, скрипты и иконки лежат в проекте (`public/assets`, `resources/views/components/icon.blade.php`), интернет не нужен.
