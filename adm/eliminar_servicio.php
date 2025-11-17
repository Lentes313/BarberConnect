<?php
include(__DIR__ . '/../config/conexion.php');
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: Login.php");
  exit();
}

$id = intval($_POST["id"]);
$conn->query("DELETE FROM services WHERE id = $id");
echo "<script>alert('Servicio eliminado correctamente'); window.location.href='servicios_admin.php';</script>";
?>
