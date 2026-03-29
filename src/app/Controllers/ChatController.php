<?php

namespace App\Controllers;

class ChatController {
    public function index() {
        echo "<h1>Ласкаво просимо до DataArt Chat!</h1>";
        echo "<p>Це головна сторінка чату. Система маршрутизації працює.</p>";
        echo "<a href='/login'>Увійти</a> | <a href='/register'>Реєстрація</a>";
    }
}