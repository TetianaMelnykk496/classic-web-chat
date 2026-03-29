<?php
namespace App\Controllers;

use App\Core\Database;

class UserController {
    public function updatePresence() {
        session_start();
        if (!isset($_SESSION['user_id'])) return;

        $data = json_decode(file_get_contents('php://input'), true);
        $status = $data['status'] ?? 'online';
        $userId = $_SESSION['user_id'];

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE users SET status = ?, last_activity = NOW() WHERE id = ?");
        $stmt->execute([$status, $userId]);
    }
}