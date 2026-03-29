<?php
namespace App\Controllers;
use App\Core\Database;

class UserController {
    public function deleteAccount() {
        session_start();
        $userId = $_SESSION['user_id'];
        $db = Database::getInstance()->getConnection();

        // Видаляємо кімнати власника (автоматично видалить повідомлення через CASCADE у БД)
        $db->prepare("DELETE FROM rooms WHERE owner_id = ?")->execute([$userId]);
        $db->prepare("DELETE FROM users WHERE id = ?")->execute([$userId]);

        session_destroy();
        header('Location: /register');
    }
}