<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'barbero') {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panel del Barbero — BarberConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --negro: #0c0c0c;
      --dorado: #c6a867;
      --gris: #9a9a9a;
      --carbon: #151515;
    }
    body {
      background: var(--negro);
      color: #f8f5ef;
      font-family: 'Montserrat', sans-serif;
    }
    .navbar {
      background: rgba(0,0,0,0.8);
      border-bottom: 1px solid rgba(198,168,103,.3);
      backdrop-filter: blur(8px);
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
    .btn-gold:hover {
      background: #b8964d;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand brand" href="#"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
    <div class="d-flex align-items-center">
      <span class="me-3">Bienvenido, <?php echo $_SESSION['nombre']; ?> 💈</span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h2 class="text-center mb-4">Panel del Barbero</h2>
  <p class="text-center text-secondary mb-5">Aquí puedes gestionar tus citas, actualizar tus servicios y conectar con tus clientes.</p>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="card p-4 text-center">
        <i class="bi bi-calendar2-check display-4 text-warning"></i>
        <h5 class="mt-3">Mis citas</h5>
        <p class="text-secondary">Consulta tus próximas citas con clientes.</p>
        <a href="#" class="btn btn-gold btn-sm mt-2">Ver citas</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-4 text-center">
        <i class="bi bi-person-gear display-4 text-warning"></i>
        <h5 class="mt-3">Servicios</h5>
        <p class="text-secondary">Actualiza tus servicios, precios y horarios.</p>
        <a href="#" class="btn btn-gold btn-sm mt-2">Gestionar</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-4 text-center">
        <i class="bi bi-chat-dots display-4 text-warning"></i>
        <h5 class="mt-3">Mensajes</h5>
        <p class="text-secondary">Chatea con tus clientes o responde preguntas.</p>
        <a href="chatbot.php" class="btn btn-gold btn-sm mt-2">Ir al chat</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
