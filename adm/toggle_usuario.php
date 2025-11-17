<?php
include(__DIR__ . '/../config/conexion.php');
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
  header("Location: Login.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = intval($_POST["user_id"]);
    $estado = $conn->query("SELECT is_active FROM users WHERE id = $user_id")->fetch_assoc()["is_active"];
    $nuevo_estado = $estado ? 0 : 1;

    $stmt = $conn->prepare("UPDATE users SET is_active = ? WHERE id = ?");
    $stmt->bind_param("ii", $nuevo_estado, $user_id);
    $stmt->execute();

    echo "<script>alert('Estado actualizado correctamente'); window.location.href='panel_admin.php';</script>";
}
$conn->close();
?>
