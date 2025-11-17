<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'barbero') {
  header("Location: Login.php");
  exit();
}

include(__DIR__ . "/../config/conexion.php");

// Obtener las citas pendientes del barbero
$stmt = $conn->prepare("
  SELECT a.id, u.full_name AS cliente, s.name AS servicio, a.starts_at, a.status
  FROM appointments a
  INNER JOIN users u ON a.client_id = u.id
  INNER JOIN services s ON a.service_id = s.id
  INNER JOIN barbers b ON a.barber_id = b.id
  WHERE b.user_id = ? AND a.status IN ('pendiente', 'confirmada')
  ORDER BY a.starts_at ASC
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$citas = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Confirmar Citas — BarberConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
  <style>
    :root {
      --negro: #0c0c0c;
      --dorado: #c6a867;
    }
    body {
      background: var(--negro);
      color: #f8f5ef;
      font-family: 'Montserrat', sans-serif;
    }
    .navbar {
      background: rgba(0,0,0,0.8);
      border-bottom: 1px solid rgba(198,168,103,.3);
    }
    .brand { font-family: 'Playfair Display', serif; color: #f8f5ef; }
    .brand span { color: var(--dorado); }
    .card {
      background: #111;
      border: 1px solid rgba(198,168,103,.2);
      border-radius: 14px;
      color: #fff;
    }
    .btn-gold {
      background: var(--dorado);
      color: #000;
      border-radius: 999px;
      font-weight: 600;
    }
    .btn-gold:hover { background: #b8964d; }
    #reader {
      width: 320px;
      margin: 0 auto;
      border: 2px solid var(--dorado);
      border-radius: 10px;
      padding: 10px;
      background: #151515;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand brand" href="panel_barbero.php"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
    <div class="d-flex align-items-center">
      <span class="me-3">Barbero: <?= htmlspecialchars($_SESSION['user_name']) ?></span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container py-5 text-center">
  <h2 class="text-warning mb-4"><i class="bi bi-qr-code-scan"></i> Confirmar cita por QR</h2>
  <p class="text-secondary mb-4">Escanea el código QR del cliente o busca su cita manualmente.</p>

  <!-- Escáner de QR -->
  <div id="reader"></div>
  <form id="formConfirm" action="procesar_confirmacion.php" method="POST" class="mt-4">
    <input type="hidden" id="appointment_id" name="appointment_id">
    <button type="submit" class="btn btn-gold" disabled id="btnConfirmar">
      <i class="bi bi-check-circle"></i> Confirmar cita
    </button>
  </form>

  <hr class="my-5">

  <h4 class="text-warning mb-3"><i class="bi bi-calendar2-week"></i> Citas pendientes</h4>
  <div class="table-responsive">
    <table class="table table-dark table-hover align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Cliente</th>
          <th>Servicio</th>
          <th>Fecha</th>
          <th>Estado</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($c = $citas->fetch_assoc()): ?>
          <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['cliente']) ?></td>
            <td><?= htmlspecialchars($c['servicio']) ?></td>
            <td><?= date("d/m/Y H:i", strtotime($c['starts_at'])) ?></td>
            <td><?= htmlspecialchars($c['status']) ?></td>
            <td>
              <form action="procesar_confirmacion.php" method="POST">
                <input type="hidden" name="appointment_id" value="<?= $c['id'] ?>">
                <button class="btn btn-gold btn-sm">Confirmar</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
const html5QrCode = new Html5Qrcode("reader");
Html5Qrcode.getCameras().then(devices => {
  if (devices && devices.length) {
    html5QrCode.start(
      devices[0].id,
      { fps: 10, qrbox: { width: 250, height: 250 } },
      (decodedText) => {
        if (decodedText.startsWith("CITA_")) {
          const id = decodedText.replace("CITA_", "");
          document.getElementById('appointment_id').value = id;
          document.getElementById('btnConfirmar').disabled = false;
          alert(`Cita detectada #${id}. Pulsa confirmar para validarla.`);
          html5QrCode.stop();
        }
      },
      (error) => {}
    );
  }
}).catch(err => console.error(err));
</script>

</body>
</html>
