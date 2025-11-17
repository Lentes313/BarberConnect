<?php
session_start();
include(__DIR__ . "/../config/conexion.php");

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION["user_id"])) {
  header("Location: Login.php");
  exit;
}

// Si se viene desde servicios_cliente.php
$servicio_preseleccionado = isset($_GET['service_id']) ? intval($_GET['service_id']) : 0;

// Obtener lista de barberos activos
$barberos = $conn->query("
  SELECT b.id, u.full_name 
  FROM barbers b 
  INNER JOIN users u ON b.user_id = u.id 
  WHERE b.is_active = 1
");

// Obtener lista de servicios activos
$servicios = $conn->query("
  SELECT id, name, duration_min, price 
  FROM services 
  WHERE is_active = 1
");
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
      --marfil: #f8f5ef;
      --dorado: #c6a867;
    }
    body { background: var(--negro); color: var(--marfil); font-family: 'Montserrat', sans-serif; }
    .navbar {
      background: rgba(0,0,0,0.8);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid rgba(198,168,103,.3);
    }
    .brand { font-family: 'Playfair Display', serif; color: var(--marfil); font-weight: 700; }
    .brand span { color: var(--dorado); }
    .btn-gold {
      background: var(--dorado); color: #000; border-radius: 999px;
      padding: .6rem 1.2rem; font-weight: 600; transition: 0.3s;
    }
    .btn-gold:hover { background: #b8964d; transform: translateY(-2px); }
    .cita-container {
      max-width: 700px; margin: 7rem auto 4rem; background: #111;
      border: 1px solid rgba(198,168,103,.2); border-radius: 16px;
      padding: 2rem 2.5rem;
    }
    .qr-box {
      text-align: center; margin-top: 2rem; padding: 1.5rem;
      border: 2px solid transparent; border-radius: 12px;
      display: none; opacity: 0; transform: translateY(20px);
      transition: all .6s ease;
      animation: borderGlow 2.5s infinite alternate ease-in-out;
    }
    .qr-box.visible { display: block; opacity: 1; transform: translateY(0); }
    #qrcode { display: flex; justify-content: center; align-items: center; margin-top: 1rem; }
    #qrcode canvas { display: block; margin: 0 auto; }
    @keyframes borderGlow {
      0% { border-color: rgba(198,168,103,0.2); box-shadow: 0 0 10px rgba(198,168,103,0.1); }
      100% { border-color: rgba(198,168,103,0.8); box-shadow: 0 0 25px rgba(198,168,103,0.4); }
    }
    footer { text-align: center; padding: 3rem 0; border-top: 1px solid rgba(198,168,103,.2); }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand brand" href="../index.php"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto gap-3">
        <li class="nav-item"><a href="../index.php" class="nav-link">Inicio</a></li>
        <li class="nav-item"><a href="../servicios_cliente.php" class="nav-link">Servicios</a></li>
        <li class="nav-item"><a href="../chatbot.php" class="nav-link">Chatbot</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="cita-container">
  <h2 class="text-center"><i class="bi bi-calendar2-plus"></i> Genera tu cita</h2>
  <p class="text-secondary text-center mb-4">Selecciona tu barbero, servicio y horario. Recibirás un código QR para confirmar tu cita.</p>

  <form id="formCita" action="guardar_cita.php" method="POST" onsubmit="return prepararDatos()">
    <div class="mb-3">
      <label for="barbero">Barbero</label>
      <select name="barber_id" id="barbero" class="form-select" required>
        <option value="">Selecciona un barbero</option>
        <?php while ($b = $barberos->fetch_assoc()): ?>
          <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['full_name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="servicio">Servicio</label>
      <select name="service_id" id="servicio" class="form-select" required>
        <option value="">Selecciona un servicio</option>
        <?php while ($s = $servicios->fetch_assoc()): ?>
          <option value="<?= $s['id'] ?>" <?= ($servicio_preseleccionado == $s['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($s['name']) ?> — <?= $s['duration_min'] ?> min ($<?= $s['price'] ?>)
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="fecha">Fecha</label>
      <input type="date" name="fecha" id="fecha" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="hora">Hora</label>
      <input type="time" name="hora" id="hora" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="notas">Notas adicionales</label>
      <textarea name="notas" id="notas" class="form-control" rows="2" placeholder="Ej. Prefiero corte con tijera..."></textarea>
    </div>

    <input type="hidden" name="starts_at" id="starts_at">
    <input type="hidden" name="duration_min" id="duration_min">

    <button type="submit" class="btn btn-gold w-100 mt-3"><i class="bi bi-qr-code"></i> Confirmar cita</button>
  </form>

  <div id="qrResult" class="qr-box">
    <h5 class="mb-3">Tu cita está lista</h5>
    <div id="qrcode"></div>
    <p class="text-secondary mt-3" id="qrText"></p>
    <button id="descargarQR" class="btn btn-outline-light mt-3">
      <i class="bi bi-download"></i> Descargar QR
    </button>
  </div>
</div>

<footer>
  <div class="brand mb-2"><i class="bi bi-scissors"></i> Barber<span>Connect</span></div>
  <small class="text-secondary d-block mb-3">Conecta, agenda y mejora tu estilo — © <?= date('Y') ?></small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
const params = new URLSearchParams(window.location.search);

if (params.get('cita') === 'ok') {
  const qrBox = document.getElementById('qrResult');
  const qrText = document.getElementById('qrText');
  const qrCodeDiv = document.getElementById('qrcode');

  const id      = params.get('id')       || '';
  const fecha   = params.get('fecha')    || '';
  const hora    = params.get('hora')     || '';
  const servicio= decodeURIComponent(params.get('servicio') || '');
  const cliente = decodeURIComponent(params.get('cliente')  || '');
  const barbero = decodeURIComponent(params.get('barbero')  || '');
  const token   = params.get('token')    || '';   // <<--- AQUÍ VIENE EL TOKEN CORTO
  const redir   = params.get('redir')    || '../index.php';

  // Animación de éxito (la que ya tienes)
  const overlay = document.createElement('div');
  overlay.style = `
    position:fixed;inset:0;background:rgba(12,12,12,.95);
    display:flex;flex-direction:column;align-items:center;justify-content:center;
    z-index:9999;transition:opacity .8s ease;
  `;
  overlay.innerHTML = `
    <div style="color:#c6a867;font-size:6rem;animation:pop .6s ease;">
      <i class="bi bi-check-circle-fill"></i>
    </div>
    <h3 style="color:#f8f5ef;margin-top:1rem;font-family:Montserrat,sans-serif">
      ¡Cita registrada con éxito!
    </h3>
  `;
  document.body.appendChild(overlay);
  const style = document.createElement('style');
  style.textContent = `@keyframes pop{0%{transform:scale(0);opacity:0}60%{transform:scale(1.2);opacity:1}100%{transform:scale(1)}}`;
  document.head.appendChild(style);

  setTimeout(()=>{ overlay.style.opacity='0'; setTimeout(()=>overlay.remove(),800); }, 2000);

  // Generar QR después de la animación
  setTimeout(() => {
    if (!qrCodeDiv) return;
    qrCodeDiv.innerHTML = '';

    // Texto visible (resumen)
    qrText.textContent = `Cita #${id} — ${servicio} — ${fecha} ${hora}`;

    //  QR MUY CORTO: SOLO EL TOKEN
    //const qrPayload = (token || `Q${id}`).trim(); // fallback mínimo
    // En lugar de meter solo el token
    const qrPayload = `${window.location.origin}/barberia/citas/verificar_qr.php?token=${encodeURIComponent(token)}`;


    // Generar QR (nivel L = mayor capacidad)
    new QRCode(qrCodeDiv, {
      text: qrPayload,
      width: 260,
      height: 260,
      colorDark: '#c6a867',
      colorLight: '#0c0c0c',
      correctLevel: QRCode.CorrectLevel.L
    });

    qrBox.style.display = 'block';
    setTimeout(()=>qrBox.classList.add('visible'), 150);

    // Nota e instrucciones
    const note = document.createElement('p');
    note.className = 'text-secondary mt-2';
    note.textContent = '📱 Escanea este código al llegar a la barbería. (Token: ' + qrPayload + ')';
    qrBox.appendChild(note);

    // Descargar QR
    document.getElementById('descargarQR').addEventListener('click', () => {
      const canvas = qrCodeDiv.querySelector('canvas');
      const link = document.createElement('a');
      link.download = `Cita_${id}.png`;
      link.href = canvas.toDataURL('image/png');
      link.click();
    });

    // Redirección en 8s
    const msg = document.createElement('p');
    msg.classList.add('text-secondary','mt-3');
    msg.innerHTML = "Serás redirigido al inicio en <strong id='countdown'>8</strong> segundos...";
    qrBox.appendChild(msg);

    let s = 8; const cd = document.getElementById('countdown');
    const intv = setInterval(()=>{ s--; cd.textContent = s; if(s<=0){ clearInterval(intv); window.location.href = redir; }}, 1000);
  }, 2300);
}
</script>




<script>
function prepararDatos() {
  const fecha = document.getElementById('fecha').value;
  const hora = document.getElementById('hora').value;
  const servicioSelect = document.getElementById('servicio');
  const selectedOption = servicioSelect.options[servicioSelect.selectedIndex].text;
  const match = selectedOption.match(/(\d+)\s*min/);
  const duracion = match ? parseInt(match[1]) : 30;

  if (!fecha || !hora) {
    alert("Por favor selecciona una fecha y hora válidas.");
    return false;
  }
  document.getElementById('starts_at').value = `${fecha} ${hora}:00`;
  document.getElementById('duration_min').value = duracion;
  return true;
}
</script>
</body>
</html>
