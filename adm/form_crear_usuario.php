<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../Login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Crear Usuario — BarberConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
  <div class="container mt-5" style="max-width:600px;">
    <h3 class="text-warning mb-4 text-center">Crear nuevo usuario</h3>
    <form action="crear_usuario.php" method="POST" class="p-4 bg-black rounded border border-warning">
      <div class="mb-3">
        <label>Nombre completo</label>
        <input type="text" name="nombre" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Contraseña</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Rol</label>
        <select name="role" class="form-select">
          <option value="barbero">Barbero</option>
          <option value="admin">Administrador</option>
        </select>
      </div>
      <button type="submit" class="btn btn-gold w-100">Crear usuario</button>
      <a href="panel_admin.php" class="btn btn-outline-light w-100 mt-3">Volver al panel</a>
    </form>
  </div>
</body>
</html>
