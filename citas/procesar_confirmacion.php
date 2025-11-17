<?php
include(__DIR__ . '/../config/conexion.php');
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'barbero') {
  header("Location: Login.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $appointment_id = intval($_POST["appointment_id"]);

    // Actualizar estado
    $stmt = $conn->prepare("UPDATE appointments SET status = 'confirmada', updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $appointment_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<script>alert('✅ Cita confirmada correctamente'); window.location.href='confirmar_cita.php';</script>";
    } else {
        echo "<script>alert('⚠️ No se encontró la cita o ya estaba confirmada'); window.location.href='confirmar_cita.php';</script>";
    }
    $stmt->close();
}
$conn->close();
?>
