<?php
include(__DIR__ . '/../config/conexion.php');
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: Login.php");
  exit();
}

$name = trim($_POST["name"]);
$description = trim($_POST["description"]);
$duration = intval($_POST["duration_min"]);
$price = floatval($_POST["price"]);
$id = isset($_POST["id"]) ? intval($_POST["id"]) : 0;

if ($id > 0) {
    // Actualizar
    $stmt = $conn->prepare("UPDATE services SET name=?, description=?, duration_min=?, price=? WHERE id=?");
    $stmt->bind_param("ssidi", $name, $description, $duration, $price, $id);
    $msg = "Servicio actualizado correctamente.";
} else {
    // Insertar nuevo
    $stmt = $conn->prepare("INSERT INTO services (name, description, duration_min, price, is_active, created_at) VALUES (?, ?, ?, ?, 1, NOW())");
    $stmt->bind_param("ssid", $name, $description, $duration, $price);
    $msg = "Servicio agregado correctamente.";
}

if ($stmt->execute()) {
    echo "<script>alert('$msg'); window.location.href='servicios_admin.php';</script>";
} else {
    echo "<script>alert('Error al guardar el servicio'); window.location.href='servicios_admin.php';</script>";
}
$stmt->close();
$conn->close();
?>
