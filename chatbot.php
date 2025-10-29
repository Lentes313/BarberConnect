<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BarberConnect — Chatbot inteligente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --negro: #0c0c0c;
            --carbon: #151515;
            --marfil: #f8f5ef;
            --dorado: #c6a867;
            --gris: #9a9a9a;
        }
        body {
            background: var(--negro);
            color: var(--marfil);
            font-family: 'Montserrat', sans-serif;
            overflow-x: hidden;
        }
        .navbar {
            background: rgba(0,0,0,0.8);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(198,168,103,.3);
        }
        .brand { font-family: 'Playfair Display', serif; color: var(--marfil); font-weight: 700; }
        .brand span { color: var(--dorado); }
        .btn-gold {
            background: var(--dorado);
            color: #000;
            border-radius: 999px;
            padding: .6rem 1.2rem;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-gold:hover { background: #b8964d; transform: translateY(-2px); }

        /* Chatbot UI */
        .chat-container {
            margin-top: 6rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            background: #111;
            border-radius: 16px;
            border: 1px solid rgba(198,168,103,.2);
            height: 70vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .chat-header {
            background: rgba(198,168,103,0.1);
            border-bottom: 1px solid rgba(198,168,103,.3);
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .chat-header i {
            color: var(--dorado);
            font-size: 1.4rem;
        }
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: .8rem;
        }
        .message {
            padding: .75rem 1rem;
            border-radius: 12px;
            max-width: 75%;
            word-wrap: break-word;
        }
        .user-message {
            align-self: flex-end;
            background: var(--dorado);
            color: #000;
        }
        .bot-message {
            align-self: flex-start;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(198,168,103,.15);
        }
        .chat-input {
            border-top: 1px solid rgba(198,168,103,.2);
            display: flex;
            gap: .5rem;
            padding: 1rem;
            background: #0f0f0f;
        }
        .chat-input input {
            flex: 1;
            background: transparent;
            border: 1px solid rgba(198,168,103,.2);
            border-radius: 999px;
            color: var(--marfil);
            padding: .5rem 1rem;
            outline: none;
        }
        .chat-input button {
            border: none;
            background: var(--dorado);
            color: #000;
            border-radius: 999px;
            padding: .5rem 1.2rem;
            transition: 0.3s;
        }
        .chat-input button:hover { background: #b8964d; }

        /* Animación simple */
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .message {
            animation: fadeInUp 0.4s ease forwards;
        }

        footer {
            text-align: center;
            padding: 3rem 0;
            border-top: 1px solid rgba(198,168,103,.2);
        }
        .footer-link { color: #bfb8a9; text-decoration: none; }
        .footer-link:hover { color: var(--marfil); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand brand" href="index.php"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto gap-3">
                <li class="nav-item"><a href="index.php" class="nav-link">Inicio</a></li>
                <li class="nav-item"><a href="barberos.php" class="nav-link">Barberos</a></li>
                <li class="nav-item"><a href="cita.php" class="nav-link">Citas</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Chatbot -->
<div class="chat-container">
    <div class="chat-header">
        <i class="bi bi-robot"></i>
        <div>
            <strong>Asistente BarberConnect</strong><br>
            <small class="text-secondary">Pregúntame lo que quieras sobre servicios o precios 💬</small>
        </div>
    </div>
    <div class="chat-messages" id="chatMessages">
        <div class="message bot-message">👋 ¡Hola! Soy tu asistente virtual. ¿En qué puedo ayudarte hoy?</div>
    </div>
    <form class="chat-input" id="chatForm">
        <input type="text" id="userInput" placeholder="Escribe tu mensaje..." required>
        <button type="submit"><i class="bi bi-send"></i></button>
    </form>
</div>

<footer>
    <div class="brand mb-2"><i class="bi bi-scissors"></i> Barber<span>Connect</span></div>
    <small class="text-secondary d-block mb-3">Conecta, agenda y mejora tu estilo — © <?php echo date('Y'); ?></small>
    <a href="terminos.php" class="footer-link me-3">Términos</a>
    <a href="privacidad.php" class="footer-link">Privacidad</a>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const chatForm = document.getElementById('chatForm');
const chatMessages = document.getElementById('chatMessages');
const userInput = document.getElementById('userInput');

// Simulación de respuestas automáticas
const respuestas = {
    'precio': 'Los cortes clásicos comienzan desde $350 MXN y los servicios premium desde $500 MXN.',
    'horario': 'Abrimos de lunes a sábado de 9:00 AM a 8:00 PM.',
    'domicilio': 'Sí, algunos barberos ofrecen servicio a domicilio. Puedes filtrarlo en la sección \"Barberos\".',
    'cita': 'Puedes generar tu cita fácilmente en la sección \"Citas\" y recibirás un código QR.',
};

chatForm.addEventListener('submit', e => {
    e.preventDefault();
    const mensaje = userInput.value.trim();
    if (!mensaje) return;

    // Mensaje del usuario
    const userMsg = document.createElement('div');
    userMsg.className = 'message user-message';
    userMsg.textContent = mensaje;
    chatMessages.appendChild(userMsg);

    // Respuesta simulada del bot
    setTimeout(() => {
        const botMsg = document.createElement('div');
        botMsg.className = 'message bot-message';
        const lower = mensaje.toLowerCase();
        let respuesta = 'No estoy seguro de eso 🤔, pero pronto sabré más.';
        for (const key in respuestas) {
            if (lower.includes(key)) respuesta = respuestas[key];
        }
        botMsg.textContent = respuesta;
        chatMessages.appendChild(botMsg);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }, 700);

    userInput.value = '';
    chatMessages.scrollTop = chatMessages.scrollHeight;
});
</script>
</body>
</html>
