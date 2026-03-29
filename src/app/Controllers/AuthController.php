<?php
namespace App\Controllers;
use App\Models\User;

class AuthController {
    public function showRegister() {
        require_once __DIR__ . '/../Views/auth/register.php';
    }

    public function register() {
        $user = new User();
        if ($user->findByEmail($_POST['email']) || $user->findByUsername($_POST['username'])) {
            die("Користувач вже існує!");
        }
        $user->register($_POST['username'], $_POST['email'], $_POST['password']);
        header('Location: /login');
    }

    public function showLogin() {
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function login() {
        $userModel = new User();
        $user = $userModel->findByEmail($_POST['email']);
        if ($user && password_verify($_POST['password'], $user['password_hash'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: /');
        } else {
            die("Невірний логін або пароль");
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header('Location: /login');
    }
}