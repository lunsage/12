# Практическая работа: Маршрутизация в Laravel

## Файл маршрутов

`routes/web.php` содержит 6 маршрутов, из них 4 с параметрами и 3 именованных.

## Проверка в браузере (`php artisan serve`)

| URL | Ответ |
|---|---|
| `http://127.0.0.1:8000/` | `<h1>Главная страница</h1>` |
| `http://127.0.0.1:8000/about` | `Страница о нашем проекте` |
| `http://127.0.0.1:8000/user/7` | `Страница пользователя №7` |
| `http://127.0.0.1:8000/hello/Анна` | `Привет, Анна!` |
| `http://127.0.0.1:8000/posts/3/comments/12` | `Статья №3, комментарий №12` |
| `http://127.0.0.1:8000/posts/5` | `Просмотр статьи №5` |

## Вывод `php artisan route:list --except-vendor`

```text
GET|HEAD  / ................................ home › routes/web.php:6
GET|HEAD  about .............................. routes/web.php:11
GET|HEAD  hello/{name?} .................... hello › routes/web.php:21
GET|HEAD  posts/{id} ................... posts.show › routes/web.php:31
GET|HEAD  posts/{post}/comments/{comment} .... routes/web.php:26
GET|HEAD  user/{id} .......................... routes/web.php:16

Showing [6] routes
```

## Чек-лист

- [x] В `routes/web.php` описано 6 маршрутов.
- [x] Минимум 2 маршрута принимают параметр из адреса (`{id}`, `{name?}`, `{post}`, `{comment}`).
- [x] Минимум 2 маршрута именованные (`home`, `hello`, `posts.show`).
- [x] Каждый адрес проверен через запущенный `php artisan serve`.
- [x] Вывод `php artisan route:list` показывает маршруты и имена.
- [x] Подготовлен `web.php` и демонстрация.