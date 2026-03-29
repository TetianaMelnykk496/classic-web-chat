<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Classic Web Chat</title>
    <link rel="stylesheet" href="/css/classic-chat.css">
</head>
<body>
<div class="chat-container">
    <div class="sidebar">
        <div class="user-profile">
            <strong><?= $_SESSION['username'] ?></strong>
            <a href="/logout" style="color: #ff7675; font-size: 0.8em;">Вийти</a>
        </div>

        <div class="section-title">Кімнати</div>
        <div class="room-list">
            <div class="item active"># Загальний чат</div>
            <div class="item"># ІПЗ-2026</div>
        </div>

        <div class="section-title">Друзі (Вимога 2.3.1)</div>
        <div id="friend-list">
        </div>
    </div>

    <div class="main-chat">
        <div class="chat-header"># Загальний чат</div>
        <div class="messages-area" id="chat-window">
        </div>

        <div class="message-input-area">
            <input type="text" placeholder="Напишіть повідомлення..." id="msg-input">
            <button id="send-btn">Надіслати</button>
        </div>
    </div>
</div>
<script src="/js/chat.js"></script>
</body>
</html>