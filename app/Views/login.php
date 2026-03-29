<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вхід - DataArt Chat</title>
    <link rel="stylesheet" href="/css/classic-chat.css">
</head>
<body>
<div class="auth-container">
    <h2>Вхід у систему</h2>
    <form action="/auth/login" method="POST">
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Пароль" required><br>
        <button type="submit">Увійти</button>
    </form>
</div>
</body>
</html>