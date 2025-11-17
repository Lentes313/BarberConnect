<?php
include(__DIR__ . '/../config/conexion.php');
session_start();

// 1️⃣ Recibir el token del QR
$token = isset($_GET['token']) ? trim($_GET['token']) : '';

if (empty($token)) {
    echo "<h2 style='color:red; text-align:center;'>❌ Código QR no válido.</h2>";
    exit;
}

// 2️⃣ Buscar cita con ese token
$stmt = $conn->prepare("
    SELECT 
        a.id,
        a.starts_at,
        a.duration_min,
        a.status,
        a.qr_valid_until,
        s.name AS servicio,
        u1.full_name AS cliente,
        u2.full_name AS barbero
    FROM appointments a
    INNER JOIN users u1 ON a.client_id = u1.id
    INNER JOIN barbers b ON a.barber_id = b.id
    INNER JOIN users u2 ON b.user_id = u2.id
    INNER JOIN services s ON a.service_id = s.id
    WHERE a.qr_token = ?
");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();
$cita = $result->fetch_assoc();

if (!$cita) {
    echo "<h2 style='color:red; text-align:center;'>❌ QR no registrado en el sistema.</h2>";
    exit;
}

// 3️⃣ Verificar validez del QR
$ahora = date("Y-m-d H:i:s");
if ($ahora > $cita['qr_valid_until']) {
    echo "<h2 style='color:orange; text-align:center;'>⚠️ Este código QR ha expirado.</h2>";
    exit;
}

// 4️⃣ (Opcional) Registrar check-in
$check_msg = "";
if ($cita['status'] === 'PENDING') {
    $update = $conn->prepare("UPDATE appointments SET status = 'CHECKED_IN', updated_at = NOW() WHERE id = ?");
    $update->bind_param("i", $cita['id']);
    $update->execute();
    if ($update->affected_rows > 0) {
        $check_msg = "✅ Check-in realizado correctamente.";
    }
    $update->close();
} elseif ($cita['status'] === 'CHECKED_IN') {
    $check_msg = "✅ Cita ya fue registrada anteriormente.";
} else {
    $check_msg = "ℹ️ Estado actual: {$cita['status']}";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Verificación de QR — BarberConnect</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body {
    background: #0c0c0c;
    color: #f8f5ef;
    font-family: 'Montserrat', sans-serif;
    text-align: center;
    padding-top: 6rem;
  }
  .card {
    max-width: 480px;
    margin: 2rem auto;
    background: #111;
    border: 1px solid rgba(198,168,103,.3);
    border-radius: 16px;
    padding: 2rem;
  }
  .brand {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    color: #c6a867;
  }
  .btn-gold {
    background: #c6a867;
    border: none;
    color: #000;
    border-radius: 999px;
    padding: .6rem 1.2rem;
    font-weight: 600;
  }
  .btn-gold:hover { background: #b8964d; }
</style>
</head>
<body>
  <div class="card">
    <div class="brand mb-3"><i class="bi bi-scissors"></i> BarberConnect</div>
    <h3><i class="bi bi-person-badge"></i> Cita verificada</h3>

    <p class="mt-3">
      <strong>Cliente:</strong> <?= htmlspecialchars($cita['cliente']) ?><br>
      <strong>Barbero:</strong> <?= htmlspecialchars($cita['barbero']) ?><br>
      <strong>Servicio:</strong> <?= htmlspecialchars($cita['servicio']) ?><br>
      <strong>Fecha:</strong> <?= date("d/m/Y H:i", strtotime($cita['starts_at'])) ?><br>
      <strong>Duración:</strong> <?= intval($cita['duration_min']) ?> min
    </p>

    <p class="mt-3 text-success fw-bold"><?= $check_msg ?></p>

    <a href="../index.php" class="btn btn-gold mt-3"><i class="bi bi-house-door"></i> Volver al inicio</a>
  </div>
</body>
</html>
