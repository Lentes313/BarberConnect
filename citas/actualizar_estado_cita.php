<?php
include(__DIR__ . "/../config/conexion.php");
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'barbero') {
  header("Location: Login.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $appointment_id = intval($_POST["appointment_id"]);
    $estado = trim($_POST["estado"]);

    // Validar estado permitido
    $permitidos = ['completada', 'cancelada'];
    if (!in_array($estado, $permitidos)) {
        echo "<script>alert('Estado no permitido.'); window.location.href='gestionar_citas.php';</script>";
        exit;
    }

    $stmt = $conn->prepare("UPDATE appointments SET status = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("si", $estado, $appointment_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<script>alert('✅ Cita marcada como $estado.'); window.location.href='gestionar_citas.php';</script>";
    } else {
        echo "<script>alert('⚠️ No se pudo actualizar la cita.'); window.location.href='gestionar_citas.php';</script>";
    }

    $stmt->close();
}
$conn->close();
?>
