<?php
include(__DIR__ . '/../config/conexion.php');
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../Login.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nombre = trim($_POST["nombre"]);
  $email = trim($_POST["email"]);
  $password = password_hash($_POST["password"], PASSWORD_BCRYPT);

  // Crear usuario con rol 'barbero'
  $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role, is_active) VALUES (?, ?, ?, 'barbero', 1)");
  $stmt->bind_param("sss", $nombre, $email, $password);

  if ($stmt->execute()) {
    $user_id = $stmt->insert_id;
    $stmt->close();

    // Crear entrada en tabla barbers
    $conn->query("INSERT INTO barbers (user_id, is_active) VALUES ($user_id, 1)");

    echo "<script>alert('✅ Barbero registrado correctamente.'); window.location.href='gestionar_barberos.php';</script>";
  } else {
    echo "<script>alert('⚠️ Error al registrar barbero.'); window.history.back();</script>";
  }
}
$conn->close();
?>
