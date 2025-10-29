<?php
session_start();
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

    <form method="POST" action="procesar_registro.php">
      <div class="mb-3 text-start">
        <label for="nombre" class="form-label text-light">Nombre completo</label>
        <input type="text" id="nombre" name="nombre" class="form-control" required>
      </div>
      <div class="mb-3 text-start">
        <label for="usuario" class="form-label text-light">Usuario</label>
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
      ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
    </p>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
