<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Реєстрація - DataArt Chat</title>
    <link rel="stylesheet" href="/css/classic-chat.css">
</head>
<body class="auth-page">
<div class="auth-card">
    <h2>Створити акаунт</h2>
    <form action="/register" method="POST">
        <input type="text" name="username" placeholder="Нікнейм" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <button type="submit">Зареєструватися</button>
    </form>
    <p>Вже є акаунт? <a href="/login">Увійти</a></p>
</div>
</body>
</html>