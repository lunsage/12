<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // было: Route::get('/', ...)
    public function home()
    {
        return '<h1>Главная страница</h1>';
    }

    // было: Route::get('/hello/{name?}', ...)
    public function hello(string $name = 'гость')
    {
        return 'Привет, ' . $name . '!';
    }

    // было: Route::get('/user/{id}', ...)
    public function show(string $id)
    {
        return 'Страница пользователя №' . $id;
    }
}
