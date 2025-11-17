<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'barbero') {
  header("Location: ../Login.php");
  exit();
}

include(__DIR__ . '/../config/conexion.php');

// Obtener ID del barbero
$stmt = $conn->prepare("SELECT id FROM barbers WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$barber = $stmt->get_result()->fetch_assoc();
$barber_id = $barber ? $barber['id'] : 0;

// Obtener servicios del barbero usando barber_services
$sql = "
    SELECT bs.id as barber_service_id, s.id as service_id, s.name, s.description, s.duration_min, s.price, bs.is_active 
    FROM barber_services bs
    INNER JOIN services s ON bs.service_id = s.id
    WHERE bs.barber_id = ?
    ORDER BY bs.is_active DESC, s.name ASC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $barber_id);
$stmt->execute();
$servicios = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mis Servicios — BarberConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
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
    th { background: var(--dorado); color: #000; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand brand" href="../panel_barbero.php"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
    <div class="d-flex align-items-center">
      <span class="me-3">Barbero: <?= htmlspecialchars($_SESSION['user_name']) ?></span>
      <a href="../logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h2 class="text-center mb-4 text-warning">Gestión de Mis Servicios</h2>

  <!-- Tabla de servicios -->
  <div class="card p-4">
    <h5 class="mb-3"><i class="bi bi-list-check"></i> Mis servicios</h5>
    <div class="table-responsive">
      <table class="table table-dark table-hover align-middle">
        <thead>
          <tr>
            <th>ID Servicio</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Duración</th>
            <th>Precio</th>
            <th>Estado</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($s = $servicios->fetch_assoc()): ?>
            <tr>
              <td><?= $s['service_id'] ?></td>
              <td><?= htmlspecialchars($s['name']) ?></td>
              <td><?= !empty($s['description']) ? htmlspecialchars($s['description']) : '<span class="text-muted">Sin descripción</span>' ?></td>
              <td><?= $s['duration_min'] ?> min</td>
              <td>$<?= number_format($s['price'], 2) ?></td>
              <td>
                <?php if ($s['is_active']): ?>
                  <span class="badge bg-success">Activo</span>
                <?php else: ?>
                  <span class="badge bg-danger">Inactivo</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="d-flex flex-wrap gap-1">
                  <form action="gestionar_servicio.php" method="POST">
                    <input type="hidden" name="barber_service_id" value="<?= $s['barber_service_id'] ?>">
                    <input type="hidden" name="action" value="<?= $s['is_active'] ? 'deactivate' : 'activate' ?>">
                    <button class="btn btn-gold btn-sm" type="submit">
                      <?= $s['is_active'] ? 'Desactivar' : 'Activar' ?>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>