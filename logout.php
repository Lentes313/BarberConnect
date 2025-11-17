<?php
// logout.php — Finaliza la sesión del usuario y lo redirige al login

session_start();      // Inicia la sesión si aún no lo está
session_unset();      // Elimina todas las variables de sesión
session_destroy();    // Destruye la sesión actual

// Redirige al login
header("Location: login.php");
exit;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="refresh" content="1.5;url=login.php">
  <title>Cerrando sesión...</title>
  <style>
    body {
      background: #0c0c0c;
      color: #f8f5ef;
      font-family: 'Montserrat', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }
    .msg {
      text-align: center;
      font-size: 1.2rem;
    }
  </style>
</head>
<body>
  <div class="msg">
    <p>👋 Cerrando sesión...</p>
    <p>Serás redirigido al inicio de sesión.</p>
  </div>
</body>
</html>