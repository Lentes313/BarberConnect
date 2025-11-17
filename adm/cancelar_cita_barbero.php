<?php
include(__DIR__ . '/../config/conexion.php');
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: ../Login.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $cita_id = intval($_POST["cita_id"]);
  $barber_id = intval($_POST["barber_id"]);

  $stmt = $conn->prepare("UPDATE appointments SET status = 'CANCELLED' WHERE id = ?");
  $stmt->bind_param("i", $cita_id);
  $stmt->execute();

  if ($stmt->affected_rows > 0) {
    echo "<script>alert('✅ Cita cancelada correctamente.'); window.location.href='ver_citas_barbero.php?id=$barber_id';</script>";
  } else {
    echo "<script>alert('⚠️ No se pudo cancelar la cita.'); window.history.back();</script>";
  }

  $stmt->close();
}
$conn->close();
?>
