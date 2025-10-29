<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BarberConnect — Generar cita</title>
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
    .cita-container {
      max-width: 700px;
      margin: 7rem auto 4rem;
      background: #111;
      border: 1px solid rgba(198,168,103,.2);
      border-radius: 16px;
      padding: 2rem 2.5rem;
    }
    .qr-box {
      text-align: center;
      margin-top: 2rem;
      padding: 1.5rem;
      border: 1px solid rgba(198,168,103,.3);
      border-radius: 12px;
      display: none;
      opacity: 0;
      transform: translateY(20px);
      transition: all .6s ease;
    }
    .qr-box.visible {
      display: block;
      opacity: 1;
      transform: translateY(0);
    }
    #qrcode {
      display: flex;
      justify-content: center;
      align-items: center;
      margin-top: 1rem;
    }
    #qrcode canvas {
      display: block;
      margin: 0 auto;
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
        <li class="nav-item"><a href="chatbot.php" class="nav-link">Chatbot</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="cita-container">
  <h2 class="text-center"><i class="bi bi-calendar2-plus"></i> Genera tu cita</h2>
  <p class="text-secondary text-center mb-4">
    Selecciona tu barbero, servicio y horario. Recibirás un código QR para confirmar tu cita.
  </p>

  <form id="formCita">
    <div class="mb-3">
      <label for="nombre">Tu nombre</label>
      <input type="text" id="nombre" class="form-control" placeholder="Ej. Juan Pérez" required>
    </div>
    <div class="mb-3">
      <label for="barbero">Barbero</label>
      <select id="barbero" class="form-select" required>
        <option value="">Selecciona un barbero</option>
        <option>Óscar Molina</option>
        <option>Diego Herrera</option>
        <option>Rafa Álvarez</option>
      </select>
    </div>
    <div class="mb-3">
      <label for="servicio">Servicio</label>
      <select id="servicio" class="form-select" required>
        <option value="">Selecciona un servicio</option>
        <option>Corte clásico</option>
        <option>Afeitado tradicional</option>
        <option>Corte + Barba</option>
      </select>
    </div>
    <div class="mb-3">
      <label for="fecha">Fecha</label>
      <input type="date" id="fecha" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="hora">Hora</label>
      <input type="time" id="hora" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-gold w-100 mt-3"><i class="bi bi-qr-code"></i> Generar código QR</button>
  </form>

  <div id="qrResult" class="qr-box">
    <h5 class="mb-3">Tu cita está lista</h5>
    <div id="qrcode"></div>
    <p class="text-secondary mt-3" id="qrText"></p>
    <button id="descargarQR" class="btn btn-outline-light mt-3"><i class="bi bi-download"></i> Descargar QR</button>
  </div>
</div>

<footer>
  <div class="brand mb-2"><i class="bi bi-scissors"></i> Barber<span>Connect</span></div>
  <small class="text-secondary d-block mb-3">
    Conecta, agenda y mejora tu estilo — © <?php echo date('Y'); ?>
  </small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
const form = document.getElementById('formCita');
const qrResult = document.getElementById('qrResult');
const qrText = document.getElementById('qrText');
const qrCodeDiv = document.getElementById('qrcode');
const btnDescargar = document.getElementById('descargarQR');

form.addEventListener('submit', e => {
  e.preventDefault();

  const nombre = document.getElementById('nombre').value.trim();
  const barbero = document.getElementById('barbero').value;
  const servicio = document.getElementById('servicio').value;
  const fecha = document.getElementById('fecha').value;
  const hora = document.getElementById('hora').value;

  const idCita = Math.floor(Math.random() * 100000);
  const textoVisible = `Cita #${idCita} | ${nombre} — ${barbero} | ${servicio} | ${fecha} ${hora}`;
  const textoQR = `CITA_${idCita}`; // texto corto para el QR

  qrText.textContent = textoVisible;
  qrCodeDiv.innerHTML = '';
  qrResult.classList.remove('visible');
  qrResult.style.display = 'block';

  // Generar QR centrado
  new QRCode(qrCodeDiv, {
    text: textoQR,
    width: 300,
    height: 300,
    colorDark: '#c6a867',
    colorLight: '#0c0c0c',
    correctLevel: QRCode.CorrectLevel.L
  });

  // Pequeña pausa para animación
  setTimeout(() => {
    qrResult.classList.add('visible');
    qrResult.scrollIntoView({ behavior: 'smooth' });
  }, 100);
});

// Descargar QR
btnDescargar.addEventListener('click', () => {
  const canvas = qrCodeDiv.querySelector('canvas');
  if (!canvas) {
    alert('Primero genera tu código QR.');
    return;
  }
  const link = document.createElement('a');
  link.href = canvas.toDataURL('image/png');
  link.download = 'Cita_BarberConnect.png';
  link.click();
});
</script>
</body>
</html>
