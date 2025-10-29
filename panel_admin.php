<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
  header("Location: login.php");
  exit();
}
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
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand brand" href="#"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
    <div class="d-flex align-items-center">
      <span class="me-3">Administrador: <?php echo $_SESSION['nombre']; ?> 🧑‍💼</span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h2 class="text-center mb-4">Panel del Administrador</h2>
  <p class="text-center text-secondary mb-5">Administra usuarios, barberos, servicios y estadísticas del sistema.</p>

  <div class="row g-4">
    <div class="col-md-3">
      <div class="card p-4 text-center">
        <i class="bi bi-people display-5 text-warning"></i>
        <h6 class="mt-3">Usuarios</h6>
        <p class="text-secondary">Ver y gestionar todos los usuarios registrados.</p>
        <a href="#" class="btn btn-gold btn-sm mt-2">Gestionar</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-4 text-center">
        <i class="bi bi-person-workspace display-5 text-warning"></i>
        <h6 class="mt-3">Barberos</h6>
        <p class="text-secondary">Supervisa barberos y sus servicios.</p>
        <a href="#" class="btn btn-gold btn-sm mt-2">Ver barberos</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-4 text-center">
        <i class="bi bi-calendar2-check display-5 text-warning"></i>
        <h6 class="mt-3">Citas</h6>
        <p class="text-secondary">Monitorea todas las citas agendadas.</p>
        <a href="#" class="btn btn-gold btn-sm mt-2">Ver citas</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-4 text-center">
        <i class="bi bi-graph-up display-5 text-warning"></i>
        <h6 class="mt-3">Estadísticas</h6>
        <p class="text-secondary">Consulta el rendimiento del sistema.</p>
        <a href="#" class="btn btn-gold btn-sm mt-2">Ver reportes</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
