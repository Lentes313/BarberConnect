<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: Login.php");
  exit();
}

include(__DIR__ . '/../config/conexion.php');

// Contar datos generales
$total_usuarios = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$total_barberos = $conn->query("SELECT COUNT(*) AS total FROM barbers")->fetch_assoc()['total'];
$citas_totales = $conn->query("SELECT COUNT(*) AS total FROM appointments")->fetch_assoc()['total'];
$citas_activas = $conn->query("SELECT COUNT(*) AS total FROM appointments WHERE status != 'CANCELLED'")->fetch_assoc()['total'];
$citas_canceladas = $conn->query("SELECT COUNT(*) AS total FROM appointments WHERE status = 'CANCELLED'")->fetch_assoc()['total'];

$total_servicios = $conn->query("SELECT COUNT(*) AS total FROM services")->fetch_assoc()['total'];

// Listar usuarios
$usuarios = $conn->query("SELECT id, full_name, email, role, is_active, created_at FROM users ORDER BY created_at DESC LIMIT 8");

// Listar servicios activos
$servicios = $conn->query("
  SELECT id, name, price, duration_min, is_active
  FROM services
  ORDER BY is_active DESC, name ASC
  LIMIT 10
");


// Listar citas recientes
$citas = $conn->query("
  SELECT a.id, u.full_name AS cliente, s.name AS servicio, a.starts_at, a.status
  FROM appointments a
  INNER JOIN users u ON a.client_id = u.id
  INNER JOIN services s ON a.service_id = s.id
  ORDER BY a.starts_at DESC
  LIMIT 8
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panel del Administrador — BarberConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --negro: #0c0c0c;
      --dorado: #c6a867;
      --gris: #9a9a9a;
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
    table { background: #151515; color: #fff; }
    th { background: var(--dorado); color: #000; }
    .badge-active { background-color: #198754; }
    .badge-inactive { background-color: #dc3545; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand brand" href="#"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
    <div class="d-flex align-items-center">
      <span class="me-3">Administrador: <?= htmlspecialchars($_SESSION['user_name']) ?> 🧑‍💼</span>
      <a href="../logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h2 class="text-center mb-4">Panel del Administrador</h2>
  <p class="text-center text-secondary mb-5">Administra usuarios, barberos, servicios y estadísticas del sistema.</p>

    <!-- Estadísticas -->
  <div class="row g-4 mb-5 justify-content-center text-center">
    <div class="col-12 col-md-3">
      <div class="card p-4 h-100">
        <i class="bi bi-people display-5 text-warning"></i>
        <h4 class="mt-3"><?= $total_usuarios ?></h4>
        <p class="text-secondary mb-0">Usuarios</p>
      </div>
    </div>

    <div class="col-12 col-md-3">
      <div class="card p-4 h-100">
        <i class="bi bi-person-workspace display-5 text-warning"></i>
        <h4 class="mt-3"><?= $total_barberos ?></h4>
        <p class="text-secondary mb-2">Barberos</p>
        <a href="gestionar_barberos.php" class="btn btn-gold btn-sm mt-2">Ver barberos</a>
      </div>
    </div>

    <div class="col-12 col-md-3">
      <div class="card p-4 h-100">
        <i class="bi bi-calendar2-check display-5 text-warning"></i>
        <h4 class="mt-3"><?= $citas_activas ?></h4>
        <p class="text-secondary mb-0">Citas activas</p>
        <small class="text-muted">Total: <?= $citas_totales ?> | Canceladas: <?= $citas_canceladas ?></small>
      </div>
    </div>

    <div class="col-12 col-md-3">
      <div class="card p-4 h-100">
        <i class="bi bi-scissors display-5 text-warning"></i>
        <h4 class="mt-3"><?= $total_servicios ?></h4>
        <p class="text-secondary mb-0">Servicios</p>
      </div>
    </div>
  </div>



  <!-- Tabla de usuarios -->
  <h4 class="mb-3 text-warning"><i class="bi bi-person-lines-fill"></i> Usuarios recientes</h4>
  <div class="table-responsive mb-5">
    <table class="table table-dark table-hover align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Email</th>
          <th>Rol</th>
          <th>Estado</th>
          <th>Registrado</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($u = $usuarios->fetch_assoc()): ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['full_name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['role']) ?></td>
            <td>
              <?php if ($u['is_active']): ?>
                <span class="badge bg-success">Activo</span>
              <?php else: ?>
                <span class="badge bg-danger">Inactivo</span>
              <?php endif; ?>
            </td>
            <td><?= date("d/m/Y", strtotime($u['created_at'])) ?></td>
            <td>
              <form action="toggle_usuario.php" method="POST" class="d-inline">
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                <button type="submit" class="btn btn-gold btn-sm">
                  <?= $u['is_active'] ? 'Desactivar' : 'Activar' ?>
                </button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Tabla de citas -->
  <h4 class="mb-3 text-warning"><i class="bi bi-calendar2-week"></i> Citas recientes</h4>
  <div class="table-responsive">
    <table class="table table-dark table-hover align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Cliente</th>
          <th>Servicio</th>
          <th>Fecha</th>
          <th>Estado</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($c = $citas->fetch_assoc()): ?>
          <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['cliente']) ?></td>
            <td><?= htmlspecialchars($c['servicio']) ?></td>
            <td><?= date("d/m/Y H:i", strtotime($c['starts_at'])) ?></td>
            <td>
              <?= htmlspecialchars($c['status']) ?>
              <?php if ($c['status'] !== 'CANCELLED'): ?>
                <form action="cancelar_cita.php" method="POST" class="d-inline">
                  <input type="hidden" name="cita_id" value="<?= $c['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-danger ms-2">
                    <i class="bi bi-x-circle"></i> Cancelar
                  </button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <!-- Tabla de servicios -->
<h4 class="mb-3 text-warning"><i class="bi bi-briefcase"></i> Servicios activos</h4>
<div class="table-responsive mb-5">
  <table class="table table-dark table-hover align-middle">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Duración</th>
        <th>Precio</th>
        <th>Estado</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($s = $servicios->fetch_assoc()): ?>
        <tr>
          <td><?= $s['id'] ?></td>
          <td><?= htmlspecialchars($s['name']) ?></td>
          <td><?= $s['duration_min'] ?> min</td>
          <td>$<?= number_format($s['price'], 2) ?></td>
          <td>
            <?php if ($s['is_active']): ?>
              <span class="badge bg-success">Activo</span>
            <?php else: ?>
              <span class="badge bg-danger">Inactivo</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

</div>

</body>
</html>
