<?php
session_start();
include(__DIR__ . '/../config/conexion.php');

// Validar acceso de administrador
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../Login.php");
  exit();
}

$barber_id = intval($_GET['id'] ?? 0);

// Obtener info del barbero
$stmt = $conn->prepare("
  SELECT u.full_name 
  FROM barbers b 
  INNER JOIN users u ON b.user_id = u.id 
  WHERE b.id = ?
");
$stmt->bind_param("i", $barber_id);
$stmt->execute();
$result = $stmt->get_result();
$barbero = $result->fetch_assoc();
$stmt->close();

if (!$barbero) {
  echo "<script>alert('❌ Barbero no encontrado.'); window.location.href='gestionar_barberos.php';</script>";
  exit();
}

// Consultar citas asociadas
$citas = $conn->query("
  SELECT a.id, u.full_name AS cliente, s.name AS servicio, a.starts_at, a.status
  FROM appointments a
  INNER JOIN users u ON a.client_id = u.id
  INNER JOIN services s ON a.service_id = s.id
  WHERE a.barber_id = $barber_id
  ORDER BY a.starts_at DESC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Citas del Barbero — BarberConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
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
    .btn-gold {
      background: var(--dorado);
      color: #000;
      border-radius: 999px;
      font-weight: 600;
    }
    .btn-gold:hover { background: #b8964d; }
    table { background: #111; color: #fff; }
    th { background: var(--dorado); color: #000; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="panel_admin.php"><i class="bi bi-scissors"></i> Barber<span style="color:#c6a867">Connect</span></a>
    <a href="gestionar_barberos.php" class="btn btn-outline-light btn-sm">⬅ Volver</a>
  </div>
</nav>

<div class="container py-5">
  <h3 class="text-warning mb-4 text-center">
    <i class="bi bi-calendar2-week"></i> Citas del barbero: <?= htmlspecialchars($barbero['full_name']) ?>
  </h3>

  <div class="table-responsive">
    <table class="table table-dark table-hover align-middle text-center">
      <thead>
        <tr>
          <th>ID</th>
          <th>Cliente</th>
          <th>Servicio</th>
          <th>Fecha y hora</th>
          <th>Estado</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($citas->num_rows > 0): ?>
          <?php while ($c = $citas->fetch_assoc()): ?>
            <tr>
              <td><?= $c['id'] ?></td>
              <td><?= htmlspecialchars($c['cliente']) ?></td>
              <td><?= htmlspecialchars($c['servicio']) ?></td>
              <td><?= date("d/m/Y H:i", strtotime($c['starts_at'])) ?></td>
              <td>
                <?php if ($c['status'] === 'CANCELLED'): ?>
                  <span class="badge bg-danger">Cancelada</span>
                <?php elseif ($c['status'] === 'CONFIRMED'): ?>
                  <span class="badge bg-success">Confirmada</span>
                <?php else: ?>
                  <span class="badge bg-warning text-dark">Pendiente</span>
                <?php endif; ?>
              </td>
              <td>
                <?php if ($c['status'] !== 'CANCELLED'): ?>
                  <form action="cancelar_cita_barbero.php" method="POST" class="d-inline">
                    <input type="hidden" name="cita_id" value="<?= $c['id'] ?>">
                    <input type="hidden" name="barber_id" value="<?= $barber_id ?>">
                    <button type="submit" class="btn btn-sm btn-danger">
                      <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" class="text-secondary">No hay citas registradas.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
