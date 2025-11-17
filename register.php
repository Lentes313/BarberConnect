<?php
include(__DIR__ . "/config/conexion.php");
session_start();

// Si ya hay sesión iniciada, redirigir segun el rol
if (isset($_SESSION["user_role"])) {
  switch ($_SESSION["user_role"]) {
    case "admin": header("Location: panel_admin.php"); exit;
    case "barbero": header("Location: panel_barbero.php"); exit;
    case "cliente": header("Location: index.php"); exit;
  }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nombre = trim($_POST["nombre"]);
  $telefono = trim($_POST["usuario"]); // Usamos tu campo 'usuario' como teléfono
  $email = trim($_POST["email"]);
  $rol = trim($_POST["rol"]);
  $password = $_POST["password"];
  $confirmar = $_POST["confirmar"];

  // Validaciones
  if ($password !== $confirmar) {
    echo "<script>alert('⚠️ Las contraseñas no coinciden.'); window.location.href='register.php';</script>";
    exit;
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('⚠️ Correo electrónico no válido.'); window.location.href='register.php';</script>";
    exit;
  }

  // Verificar si ya existe el correo o teléfono
  $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
  $stmt->bind_param("ss", $email, $telefono);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($result->num_rows > 0) {
    echo "<script>alert('⚠️ Ya existe una cuenta con ese correo o teléfono.'); window.location.href='register.php';</script>";
    exit;
  }

  // Encriptar la contraseña
  $password_hash = password_hash($password, PASSWORD_DEFAULT);

  // Convertir el rol a minúsculas para coincidir con la base de datos
 $rol = strtolower($rol);



  // Activar el usuario por defecto
  $is_active_user = 1;

  // Insertar usuario en tabla users
  $stmt = $conn->prepare("
    INSERT INTO users (full_name, email, phone, password_hash, role, is_active, created_at)
    VALUES (?, ?, ?, ?, ?, ?, NOW())
  ");
  $stmt->bind_param("sssssi", $nombre, $email, $telefono, $password_hash, $rol, $is_active_user);

  if ($stmt->execute()) {
      $user_id = $stmt->insert_id;

      // Si es barbero, creamos su registro en la tabla barbers
      if ($rol === "barbero") {
          $bio = "Nuevo barbero disponible en BarberConnect.";
          $is_active_barber = 1;

          $stmt_barber = $conn->prepare("
            INSERT INTO barbers (user_id, bio, is_active)
            VALUES (?, ?, ?)
          ");
          $stmt_barber->bind_param("isi", $user_id, $bio, $is_active_barber);
          $stmt_barber->execute();
          $stmt_barber->close();
      }

      echo "<script>alert('✅ Registro exitoso. Ahora puedes iniciar sesión.'); window.location.href='Login.php';</script>";
  } else {
      echo "<script>alert('❌ Error al registrar el usuario. Inténtalo nuevamente.'); window.location.href='register.php';</script>";
  }

  $stmt->close();

}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BarberConnect — Registro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --negro: #0c0c0c;
      --carbon: #151515;
      --marfil: #f8f5ef;
      --dorado: #c6a867;
    }
    body {
      background: var(--negro);
      color: var(--marfil);
      font-family: 'Montserrat', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }
    .register-box {
      background: #111;
      border: 1px solid rgba(198,168,103,.2);
      border-radius: 16px;
      padding: 3rem 2rem;
      max-width: 450px;
      width: 100%;
      text-align: center;
      box-shadow: 0 0 25px rgba(198,168,103,.1);
      animation: fadeIn 1s ease;
    }
    .register-box h2 {
      font-family: 'Playfair Display', serif;
      color: var(--marfil);
      margin-bottom: 1rem;
    }
    .register-box h2 span {
      color: var(--dorado);
    }
    .form-control {
      background: #1a1a1a;
      border: 1px solid rgba(198,168,103,.2);
      color: var(--marfil);
      border-radius: 10px;
      padding: .7rem 1rem;
    }
    .form-control:focus {
      border-color: var(--dorado);
      box-shadow: 0 0 0 0.2rem rgba(198,168,103,.25);
    }
    .btn-gold {
      background: var(--dorado);
      color: #000;
      border-radius: 999px;
      padding: .6rem 1.2rem;
      font-weight: 600;
      transition: 0.3s;
      width: 100%;
    }
    .btn-gold:hover {
      background: #b8964d;
      transform: translateY(-2px);
    }
    a {
      color: var(--dorado);
      text-decoration: none;
    }
    a:hover { text-decoration: underline; }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="register-box">
    <h2><i class="bi bi-scissors"></i> Barber<span>Connect</span></h2>
    <p class="text-secondary mb-4">Crea tu cuenta y comienza a conectar con los mejores barberos.</p>

    <form method="POST" action="register.php">
      <div class="mb-3 text-start">
        <label for="nombre" class="form-label text-light">Nombre completo</label>
        <input type="text" id="nombre" name="nombre" class="form-control" required>
      </div>
      <div class="mb-3 text-start">
        <label for="usuario" class="form-label text-light">Teléfono</label>
        <input type="text" id="usuario" name="usuario" class="form-control" required>
      </div>
      <div class="mb-3 text-start">
        <label for="email" class="form-label text-light">Correo electrónico</label>
        <input type="email" id="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3 text-start">
        <label for="rol" class="form-label text-light">Tipo de cuenta</label>
        <select id="rol" name="rol" class="form-control" required>
          <option value="">Selecciona...</option>
          <option value="cliente">Cliente</option>
          <option value="barbero">Barbero</option>
          <option value="admin">Administrador</option>
        </select>
      </div>
      <div class="mb-3 text-start">
        <label for="password" class="form-label text-light">Contraseña</label>
        <input type="password" id="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3 text-start">
        <label for="confirmar" class="form-label text-light">Confirmar contraseña</label>
        <input type="password" id="confirmar" name="confirmar" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-gold mt-3">Registrarme</button>
    </form>

    <p class="mt-4 text-secondary small">
      ¿Ya tienes cuenta? <a href="Login.php">Inicia sesión aquí</a>
    </p>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
