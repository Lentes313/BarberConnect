<?php
session_start();
include(__DIR__ . '/../config/conexion.php');

// Validar sesión de administrador
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../Login.php");
  exit();
}

$barber_id = intval($_GET['id'] ?? 0);

// Obtener información del barbero
$stmt = $conn->prepare("
  SELECT b.id AS barber_id, u.id AS user_id, u.full_name, u.email, u.is_active
  FROM barbers b
  INNER JOIN users u ON b.user_id = u.id
  WHERE b.id = ?
");
$stmt->bind_param("i", $barber_id);
$stmt->execute();
$barbero = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$barbero) {
  echo "<script>alert('❌ Barbero no encontrado.'); window.location.href='gestionar_barberos.php';</script>";
  exit();
}

// Obtener servicios activos y los que el barbero tiene
$servicios = $conn->query("SELECT id, name FROM services WHERE is_active = 1");
$asignados = $conn->query("
  SELECT service_id FROM barber_services WHERE barber_id = $barber_id
");
$servicios_asignados = [];
while ($row = $asignados->fetch_assoc()) {
  $servicios_asignados[] = $row['service_id'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Barbero — BarberConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #0c0c0c;
      color: #f8f5ef;
      font-family: 'Montserrat', sans-serif;
    }
    .btn-gold {
      background: #c6a867;
      color: #000;
      border-radius: 999px;
      font-weight: 600;
    }
    .btn-gold:hover { background: #b8964d; }
  </style>
</head>
<body>
<div class="container mt-5" style="max-width:700px;">
  <h3 class="text-warning mb-4 text-center"><i class="bi bi-pencil-square"></i> Editar Barbero</h3>

  <form action="guardar_edicion_barbero.php" method="POST" class="p-4 bg-black rounded border border-warning">
    <input type="hidden" name="barber_id" value="<?= $barbero['barber_id'] ?>">
    <input type="hidden" name="user_id" value="<?= $barbero['user_id'] ?>">

    <div class="mb-3">
      <label>Nombre completo</label>
      <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($barbero['full_name']) ?>" required>
    </div>

    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($barbero['email']) ?>" required>
    </div>

    <div class="mb-3">
      <label>Nueva contraseña (opcional)</label>
      <input type="password" name="password" class="form-control" placeholder="Deja vacío si no quieres cambiarla">
    </div>

    <div class="mb-3">
      <label>Servicios asignados</label>
      <div class="form-check-group">
        <?php while ($s = $servicios->fetch_assoc()): ?>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="servicios[]" value="<?= $s['id'] ?>"
              <?= in_array($s['id'], $servicios_asignados) ? 'checked' : '' ?>>
            <label class="form-check-label"><?= htmlspecialchars($s['name']) ?></label>
          </div>
        <?php endwhile; ?>
      </div>
    </div>

    <button type="submit" class="btn btn-gold w-100 mt-3">Guardar cambios</button>
    <a href="gestionar_barberos.php" class="btn btn-outline-light w-100 mt-3">Volver</a>
  </form>
</div>
</body>
</html>
