<?php
include(__DIR__ . '/../config/conexion.php');
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../Login.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $barber_id = intval($_POST["barber_id"]);

  // Obtener ID del usuario relacionado
  $stmt = $conn->prepare("SELECT user_id FROM barbers WHERE id = ?");
  $stmt->bind_param("i", $barber_id);
  $stmt->execute();
  $res = $stmt->get_result()->fetch_assoc();
  $stmt->close();

  if ($res) {
    $user_id = $res["user_id"];

    // Cambiar estado
    $conn->query("UPDATE users SET is_active = NOT is_active WHERE id = $user_id");
    echo "<script>alert('✅ Estado del barbero actualizado.'); window.location.href='gestionar_barberos.php';</script>";
  } else {
    echo "<script>alert('⚠️ No se encontró el barbero.'); window.history.back();</script>";
  }
}
$conn->close();
?>
