<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: Login.php");
  exit();
}

include("conexion.php");

// Obtener todos los servicios
$servicios = $conn->query("SELECT * FROM services ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gestión de Servicios — BarberConnect</title>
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
    <a class="navbar-brand brand" href="panel_admin.php"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
    <div class="d-flex align-items-center">
      <span class="me-3">Administrador: <?= htmlspecialchars($_SESSION['user_name']) ?></span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h2 class="text-center mb-4 text-warning">Gestión de Servicios</h2>

  <!-- Formulario agregar servicio -->
  <div class="card p-4 mb-5">
    <h5 class="mb-3"><i class="bi bi-plus-circle"></i> Agregar nuevo servicio</h5>
    <form action="guardar_servicio.php" method="POST" class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Nombre del servicio</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Duración (min)</label>
        <input type="number" name="duration_min" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Precio ($)</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
      </div>
      <div class="col-12">
        <label class="form-label">Descripción</label>
        <textarea name="description" class="form-control" rows="2" placeholder="Opcional..."></textarea>
      </div>
      <div class="col-12 text-end">
        <button type="submit" class="btn btn-gold">Guardar</button>
      </div>
    </form>
  </div>

  <!-- Tabla de servicios -->
  <div class="card p-4">
    <h5 class="mb-3"><i class="bi bi-list-check"></i> Lista de servicios</h5>
    <div class="table-responsive">
      <table class="table table-dark table-hover align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Duración</th>
            <th>Precio</th>
            <th>Estado</th>
            <th>Acción</th>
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
              <td>
                <div class="d-flex flex-wrap gap-1">
                  <form action="toggle_servicio.php" method="POST">
                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                    <button class="btn btn-gold btn-sm" type="submit">
                      <?= $s['is_active'] ? 'Desactivar' : 'Activar' ?>
                    </button>
                  </form>
                  <form action="guardar_servicio.php" method="POST">
                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                    <input type="hidden" name="name" value="<?= htmlspecialchars($s['name']) ?>">
                    <input type="hidden" name="description" value="<?= htmlspecialchars($s['description']) ?>">
                    <input type="hidden" name="duration_min" value="<?= $s['duration_min'] ?>">
                    <input type="hidden" name="price" value="<?= $s['price'] ?>">
                    <button class="btn btn-outline-warning btn-sm" type="submit">Editar</button>
                  </form>
                  <form action="eliminar_servicio.php" method="POST" onsubmit="return confirm('¿Eliminar este servicio?');">
                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                    <button class="btn btn-outline-danger btn-sm" type="submit">Eliminar</button>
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
