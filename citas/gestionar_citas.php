<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'barbero') {
  header("Location: Login.php");
  exit();
}

include(__DIR__ . "/../config/conexion.php");

// Obtener el ID del barbero autenticado
$stmt = $conn->prepare("SELECT id FROM barbers WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$barber = $stmt->get_result()->fetch_assoc();
$barber_id = $barber ? $barber['id'] : 0;

// Obtener citas activas (pendientes o confirmadas)
$sql = "
  SELECT a.id, u.full_name AS cliente, s.name AS servicio, a.starts_at, a.ends_at, a.status
  FROM appointments a
  INNER JOIN users u ON a.client_id = u.id
  INNER JOIN services s ON a.service_id = s.id
  WHERE a.barber_id = $barber_id AND a.status IN ('pendiente', 'confirmada')
  ORDER BY a.starts_at ASC
";
$citas = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gestionar Citas — BarberConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --negro:#0c0c0c;
      --dorado:#c6a867;
    }
    body { background:var(--negro); color:#f8f5ef; font-family:'Montserrat',sans-serif; }
    .navbar { background:rgba(0,0,0,0.8); border-bottom:1px solid rgba(198,168,103,.3); }
    .brand { font-family:'Playfair Display',serif; color:#f8f5ef; }
    .brand span { color:var(--dorado); }
    .card { background:#111; border:1px solid rgba(198,168,103,.2); border-radius:14px; }
    .btn-gold { background:var(--dorado); color:#000; border-radius:999px; font-weight:600; }
    .btn-gold:hover { background:#b8964d; }
    th { background:var(--dorado); color:#000; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand brand" href="panel_barbero.php"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
    <div class="d-flex align-items-center">
      <span class="me-3">Barbero: <?= htmlspecialchars($_SESSION["user_name"]) ?></span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h2 class="text-warning text-center mb-4"><i class="bi bi-calendar-check"></i> Gestionar mis citas</h2>
  <p class="text-secondary text-center mb-4">Marca las citas como completadas o cancélalas cuando sea necesario.</p>

  <div class="card p-3">
    <div class="table-responsive">
      <table class="table table-dark table-hover align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Servicio</th>
            <th>Fecha</th>
            <th>Hora</th>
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
                <td><?= date("d/m/Y", strtotime($c['starts_at'])) ?></td>
                <td><?= date("H:i", strtotime($c['starts_at'])) ?> - <?= date("H:i", strtotime($c['ends_at'])) ?></td>
                <td>
                  <span class="badge bg-<?= $c['status']=='confirmada'?'primary':'warning' ?>">
                    <?= htmlspecialchars($c['status']) ?>
                  </span>
                </td>
                <td>
                  <div class="d-flex gap-2 flex-wrap">
                    <form action="actualizar_estado_cita.php" method="POST">
                      <input type="hidden" name="appointment_id" value="<?= $c['id'] ?>">
                      <input type="hidden" name="estado" value="completada">
                      <button class="btn btn-success btn-sm" type="submit">
                        <i class="bi bi-check-circle"></i> Completar
                      </button>
                    </form>
                    <form action="actualizar_estado_cita.php" method="POST" onsubmit="return confirm('¿Seguro que deseas cancelar esta cita?');">
                      <input type="hidden" name="appointment_id" value="<?= $c['id'] ?>">
                      <input type="hidden" name="estado" value="cancelada">
                      <button class="btn btn-danger btn-sm" type="submit">
                        <i class="bi bi-x-circle"></i> Cancelar
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="7" class="text-center text-secondary">No tienes citas pendientes por gestionar.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
