<?php
namespace App\Models;
use App\Core\Database;
use PDO;

class Friend {
    private $db;
    public function __construct() { $this->db = Database::getInstance()->getConnection(); }

    public function sendRequest($userId, $friendId) {
        $stmt = $this->db->prepare("INSERT INTO friends (user_id, friend_id, status) VALUES (?, ?, 'pending')");
        return $stmt->execute([$userId, $friendId]);
    }

    public function getFriends($userId) {
        $stmt = $this->db->prepare("
            SELECT u.id, u.username, u.status 
            FROM users u 
            JOIN friends f ON (u.id = f.friend_id OR u.id = f.user_id) 
            WHERE (f.user_id = ? OR f.friend_id = ?) AND f.status = 'accepted' AND u.id != ?
        ");
        $stmt->execute([$userId, $userId, $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}