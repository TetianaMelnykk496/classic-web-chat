<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вхід - DataArt Chat</title>
    <link rel="stylesheet" href="/css/classic-chat.css">
</head>
<body class="auth-page">
<div class="auth-card">
    <h2>Вхід у чат</h2>
    <form action="/login" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <button type="submit">Увійти</button>
    </form>
    <p>Немає акаунту? <a href="/register">Реєстрація</a></p>
</div>
</body>
</html>