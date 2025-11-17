<?php
include(__DIR__ . '/../config/conexion.php');
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../Login.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $barber_id = intval($_POST["barber_id"]);
  $user_id = intval($_POST["user_id"]);
  $nombre = trim($_POST["nombre"]);
  $email = trim($_POST["email"]);
  $password = $_POST["password"];
  $servicios = $_POST["servicios"] ?? [];

  // Actualizar datos del usuario
  if (!empty($password)) {
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, password=? WHERE id=?");
    $stmt->bind_param("sssi", $nombre, $email, $password_hash, $user_id);
  } else {
    $stmt = $conn->prepare("UPDATE users SET full_name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $nombre, $email, $user_id);
  }
  $stmt->execute();
  $stmt->close();

  // Actualizar servicios asignados
  $conn->query("DELETE FROM barber_services WHERE barber_id = $barber_id");

  if (!empty($servicios)) {
    $stmt = $conn->prepare("INSERT INTO barber_services (barber_id, service_id) VALUES (?, ?)");
    foreach ($servicios as $sid) {
      $stmt->bind_param("ii", $barber_id, $sid);
      $stmt->execute();
    }
    $stmt->close();
  }

  echo "<script>alert('✅ Barbero actualizado correctamente.'); window.location.href='gestionar_barberos.php';</script>";
}
$conn->close();
?>
