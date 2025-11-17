<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'cliente') {
  header("Location: Login.php");
  exit();
}

include("conexion.php");

$estado = isset($_GET['estado']) ? $_GET['estado'] : '';
$fecha_inicio = isset($_GET['inicio']) ? $_GET['inicio'] : '';
$fecha_fin = isset($_GET['fin']) ? $_GET['fin'] : '';

$query = "
  SELECT a.id, s.name AS servicio, u.full_name AS barbero, a.starts_at, a.status
  FROM appointments a
  INNER JOIN services s ON a.service_id = s.id
  INNER JOIN barbers b ON a.barber_id = b.id
  INNER JOIN users u ON b.user_id = u.id
  WHERE a.client_id = ".$_SESSION['user_id']."
";

if ($estado) $query .= " AND a.status = '$estado'";
if ($fecha_inicio && $fecha_fin) $query .= " AND DATE(a.starts_at) BETWEEN '$fecha_inicio' AND '$fecha_fin'";

$query .= " ORDER BY a.starts_at DESC";
$citas = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Historial de Mis Citas — BarberConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    :root { --negro:#0c0c0c; --dorado:#c6a867; }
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
    <a class="navbar-brand brand" href="index.php"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
    <div class="d-flex align-items-center">
      <span class="me-3">Cliente: <?= htmlspecialchars($_SESSION['user_name']) ?></span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h2 class="text-warning text-center mb-4"><i class="bi bi-journal-text"></i> Mi historial de citas</h2>

  <form class="row g-3 mb-4" method="GET">
    <div class="col-md-3">
      <label class="form-label">Estado</label>
      <select name="estado" class="form-select">
        <option value="">Todos</option>
        <option value="pendiente" <?= $estado=='pendiente'?'selected':'' ?>>Pendiente</option>
        <option value="confirmada" <?= $estado=='confirmada'?'selected':'' ?>>Confirmada</option>
        <option value="completada" <?= $estado=='completada'?'selected':'' ?>>Completada</option>
        <option value="cancelada" <?= $estado=='cancelada'?'selected':'' ?>>Cancelada</option>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Desde</label>
      <input type="date" name="inicio" value="<?= htmlspecialchars($fecha_inicio) ?>" class="form-control">
    </div>
    <div class="col-md-3">
      <label class="form-label">Hasta</label>
      <input type="date" name="fin" value="<?= htmlspecialchars($fecha_fin) ?>" class="form-control">
    </div>
    <div class="col-md-3 d-flex align-items-end">
      <button class="btn btn-gold w-100"><i class="bi bi-funnel"></i> Filtrar</button>
    </div>
  </form>

  <div class="card p-3">
    <div class="table-responsive">
      <table class="table table-dark table-hover align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Servicio</th>
            <th>Barbero</th>
            <th>Fecha</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($citas->num_rows > 0): ?>
            <?php while ($c = $citas->fetch_assoc()): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['servicio']) ?></td>
                <td><?= htmlspecialchars($c['barbero']) ?></td>
                <td><?= date("d/m/Y H:i", strtotime($c['starts_at'])) ?></td>
                <td>
                <span class="badge bg-<?= $c['status']=='completada'?'success':($c['status']=='cancelada'?'danger':($c['status']=='confirmada'?'primary':'warning')) ?>">
                    <?= htmlspecialchars($c['status']) ?>
                </span>
                </td>
                <td>
                <?php if (in_array($c['status'], ['pendiente', 'confirmada'])): ?>
                    <form action="cancelar_cita.php" method="POST" onsubmit="return confirm('¿Seguro que deseas cancelar esta cita?');">
                    <input type="hidden" name="appointment_id" value="<?= $c['id'] ?>">
                    <button class="btn btn-danger btn-sm"><i class="bi bi-x-circle"></i> Cancelar</button>
                    </form>
                <?php else: ?>
                    <span class="text-secondary">—</span>
                <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6" class="text-center text-secondary">No se encontraron citas.</td></tr>
        <?php endif; ?>
        </tbody>

      </table>
    </div>
  </div>
</div>
</body>
</html>
