<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>DataArt Classic Chat</title>
    <link rel="stylesheet" href="/css/classic-chat.css">
</head>
<body>
<div class="chat-container">
    <div class="sidebar">
        <div class="sidebar-header">DataArt Chat</div>
        <div class="room-list">
            <div class="item"># Загальний чат (Public)</div>
            <div class="item"># ІПЗ-2026 (Private)</div>
        </div>
        <div class="sidebar-header">Друзі</div>
        <div class="contact-list">
            <div class="item">● Тетяна Мельник (Online)</div>
            <div class="item">○ Андрій К. (Offline)</div>
        </div>
    </div>

    <div class="main-chat">
        <div class="chat-header"># Загальний чат</div>
        <div class="messages-area" id="chat-window">
            <p><strong>Система:</strong> Ласкаво просимо до чату!</p>
        </div>
        <div class="message-input-area">
            <input type="text" placeholder="Напишіть повідомлення...">
            <button>Відправити</button>
        </div>
    </div>
</div>
<script src="/js/chat.js"></script>
</body>
</html>