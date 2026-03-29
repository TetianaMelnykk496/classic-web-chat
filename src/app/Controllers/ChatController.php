<?php
namespace App\Controllers;

use App\Core\Database;
use PDO;

class ChatController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        require_once __DIR__ . '/../Views/chat.php';
    }

    // API: Відправка повідомлення (Вимога 2.5.2)
    public function sendMessage() {
        $data = json_decode(file_get_contents('php://input'), true);
        $userId = $_SESSION['user_id'];

        $stmt = $this->db->prepare("INSERT INTO messages (room_id, sender_id, message_text) VALUES (?, ?, ?)");
        $stmt->execute([$data['room_id'], $userId, $data['message']]);

        echo json_encode(['status' => 'success']);
    }

    // API: Отримання історії (Вимога 2.5.6)
    public function getMessages() {
        $roomId = $_GET['room_id'] ?? 1;
        $stmt = $this->db->prepare("
            SELECT m.*, u.username 
            FROM messages m 
            JOIN users u ON m.sender_id = u.id 
            WHERE m.room_id = ? 
            ORDER BY m.created_at ASC
        ");
        $stmt->execute([$roomId]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = array_map(function($m) {
            return [
                'username' => $m['username'],
                'text' => htmlspecialchars($m['message_text']),
                'time' => date('H:i', strtotime($m['created_at'])),
                'self' => $m['sender_id'] == $_SESSION['user_id']
            ];
        }, $messages);

        echo json_encode($result);
    }
}