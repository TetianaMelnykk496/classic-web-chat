document.addEventListener('DOMContentLoaded', () => {
    const messageInput = document.querySelector('.message-input-area input');
    const sendBtn = document.querySelector('.message-input-area button');
    const messagesArea = document.getElementById('chat-window');
    let currentRoomId = 1; // За замовчуванням перша кімната

    // 1. Функція відправки повідомлення
    async function sendMessage() {
        const text = messageInput.value.trim();
        if (!text) return;

        try {
            const response = await fetch('/api/messages/send', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    room_id: currentRoomId,
                    message: text
                })
            });

            if (response.ok) {
                messageInput.value = '';
                loadMessages(); // Оновлюємо чат відразу після відправки
            }
        } catch (error) {
            console.error('Помилка відправки:', error);
        }
    }

    // 2. Функція завантаження повідомлень (Вимога 2.5.6)
    async function loadMessages() {
        try {
            const response = await fetch(`/api/messages/get?room_id=${currentRoomId}`);
            const messages = await response.json();

            // Зберігаємо позицію скролу
            const isAtBottom = messagesArea.scrollHeight - messagesArea.scrollTop <= messagesArea.clientHeight + 50;

            messagesArea.innerHTML = messages.map(msg => `
                <div class="message ${msg.self ? 'self' : ''}">
                    <span class="user"><strong>${msg.username}:</strong></span>
                    <span class="text">${msg.text}</span>
                    <span class="time">${msg.time}</span>
                </div>
            `).join('');

            // Автоскрол (Вимога 4.2)
            if (isAtBottom) {
                messagesArea.scrollTop = messagesArea.scrollHeight;
            }
        } catch (error) {
            console.error('Не вдалося завантажити повідомлення');
        }
    }

    // 3. Оновлення статусу присутності (Вимога 2.2.2 - AFK)
    let idleTime = 0;
    document.onmousemove = () => idleTime = 0;
    document.onkeypress = () => idleTime = 0;

    setInterval(async () => {
        idleTime++;
        let status = 'online';
        if (idleTime >= 1) status = 'AFK'; // 1 хвилина без дій

        await fetch('/api/presence/update', {
            method: 'POST',
            body: JSON.stringify({ status: status })
        });
    }, 60000); // Перевірка щохвилини

    // Слухачі подій
    sendBtn.addEventListener('click', sendMessage);
    messageInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });

    // Опитування сервера кожні 3 секунди (Вимога 3.2)
    setInterval(loadMessages, 3000);
});