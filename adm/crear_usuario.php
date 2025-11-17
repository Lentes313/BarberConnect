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
  $role = $_POST["role"];

  $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role, is_active) VALUES (?, ?, ?, ?, 1)");
  $stmt->bind_param("ssss", $nombre, $email, $password, $role);

  if ($stmt->execute()) {
    echo "<script>alert('✅ Usuario creado correctamente'); window.location.href='panel_admin.php';</script>";
  } else {
    echo "<script>alert('⚠️ Error al crear el usuario'); window.history.back();</script>";
  }

  $stmt->close();
}
$conn->close();
?>
