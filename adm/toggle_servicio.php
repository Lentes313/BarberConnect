<?php
include(__DIR__ . '/../config/conexion.php');
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: Login.php");
  exit();
}

$id = intval($_POST["id"]);
$estado = $conn->query("SELECT is_active FROM services WHERE id = $id")->fetch_assoc()["is_active"];
$nuevo = $estado ? 0 : 1;

$stmt = $conn->prepare("UPDATE services SET is_active=? WHERE id=?");
$stmt->bind_param("ii", $nuevo, $id);
$stmt->execute();

echo "<script>alert('Estado actualizado correctamente'); window.location.href='servicios_admin.php';</script>";
$conn->close();
?>
