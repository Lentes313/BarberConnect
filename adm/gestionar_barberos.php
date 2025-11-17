<?php
session_start();
include(__DIR__ . '/../config/conexion.php');

// Verificar sesión de admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../Login.php");
  exit();
}

// Consultar todos los barberos
$query = $conn->query("
  SELECT b.id AS barber_id, u.full_name, u.email, u.is_active, u.created_at
  FROM barbers b
  INNER JOIN users u ON b.user_id = u.id
  ORDER BY u.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gestión de Barberos — BarberConnect</title>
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
    .navbar {
      background: rgba(0,0,0,0.8);
      border-bottom: 1px solid rgba(198,168,103,.3);
    }
    .brand span { color: var(--dorado); }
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
    <a class="navbar-brand brand" href="panel_admin.php"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
    <a href="panel_admin.php" class="btn btn-outline-light btn-sm">⬅ Volver al panel</a>
  </div>
</nav>

<div class="container py-5">
  <h2 class="text-center text-warning mb-4"><i class="bi bi-person-workspace"></i> Gestión de Barberos</h2>

  <div class="text-center mb-4">
    <a href="form_crear_barbero.php" class="btn btn-gold">
      <i class="bi bi-person-plus"></i> Registrar nuevo barbero
    </a>
  </div>

  <div class="table-responsive">
    <table class="table table-dark table-hover align-middle text-center">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Email</th>
          <th>Estado</th>
          <th>Fecha de Registro</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($query->num_rows > 0): ?>
          <?php while ($b = $query->fetch_assoc()): ?>
            <tr>
              <td><?= $b['barber_id'] ?></td>
              <td><?= htmlspecialchars($b['full_name']) ?></td>
              <td><?= htmlspecialchars($b['email']) ?></td>
              <td>
                <?php if ($b['is_active']): ?>
                  <span class="badge bg-success">Activo</span>
                <?php else: ?>
                  <span class="badge bg-danger">Inactivo</span>
                <?php endif; ?>
              </td>
              <td><?= date("d/m/Y", strtotime($b['created_at'])) ?></td>
              <td>
                <form action="toggle_barbero.php" method="POST" class="d-inline">
                  <input type="hidden" name="barber_id" value="<?= $b['barber_id'] ?>">
                  <button type="submit" class="btn btn-sm btn-gold">
                    <?= $b['is_active'] ? 'Desactivar' : 'Activar' ?>
                  </button>
                </form>
                
                <!-- 🔹 Nuevo botón para editar -->
                <a href="editar_barbero.php?id=<?= $b['barber_id'] ?>" class="btn btn-sm btn-outline-light ms-2">
                  <i class="bi bi-pencil-square"></i> Editar
                </a>
                <a href="ver_citas_barbero.php?id=<?= $b['barber_id'] ?>" class="btn btn-sm btn-outline-warning ms-2">
                  <i class="bi bi-calendar2-week"></i> Ver citas
                </a>

              </td>

            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" class="text-secondary">No hay barberos registrados.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
