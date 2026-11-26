# Практическая работа 12: Контроллеры в Laravel

## Что сделано

- Создан контроллер `app/Http/Controllers/PageController.php`.
- Логика 3 маршрутов перенесена из замыканий в методы контроллера: `home`, `hello`, `show`.
- Маршруты в `routes/web.php` привязаны к методам контроллера.

## Проверка в браузере (`php artisan serve`)

| URL | Ответ |
|---|---|
| `http://127.0.0.1:8000/` | `<h1>Главная страница</h1>` |
| `http://127.0.0.1:8000/hello/Анна` | `Привет, Анна!` |
| `http://127.0.0.1:8000/user/7` | `Страница пользователя №7` |

## Вывод `php artisan route:list --except-vendor`

```text
GET|HEAD  / ............. home › PageController@home
GET|HEAD  hello/{name?} . hello › PageController@hello
GET|HEAD  user/{id} ............ PageController@show

Showing [3] routes
```

## Чек-лист

- [x] Контроллер создан (`PageController.php`).
- [x] В контроллер перенесена логика 3 маршрутов.
- [x] Маршруты привязаны как `[PageController::class, 'метод']`, есть `use`.
- [x] В `web.php` нет замыканий с логикой.
- [x] Адреса проверены в браузере.
- [x] `route:list` показывает `PageController@метод`.