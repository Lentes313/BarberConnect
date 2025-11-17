<?php
include(__DIR__ . "/config/conexion.php");
session_start();

// Verificar que el usuario es barbero
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'barbero') {
    header("Location: ../Login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['appointment_id'], $_POST['status'])) {
    $appointment_id = intval($_POST['appointment_id']);
    $status = trim($_POST['status']);
    
    // Validar que el status esté dentro de los valores permitidos del ENUM
    $allowed_statuses = ['PENDING', 'CONFIRMED', 'CHECKED_IN', 'NO_SHOW', 'CANCELLED', 'COMPLETED'];
    
    if (!in_array($status, $allowed_statuses)) {
        echo "<script>alert('Error: Estado no válido. Los estados permitidos son: PENDING, CONFIRMED, CHECKED_IN, NO_SHOW, CANCELLED, COMPLETED'); window.history.back();</script>";
        exit();
    }
    
    $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $appointment_id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Estado actualizado correctamente a: " . $status . "'); window.history.back();</script>";
    } else {
        echo "<script>alert('Error al actualizar: " . $conn->error . "'); window.history.back();</script>";
    }
    
    $stmt->close();
} else {
    echo "<script>alert('Datos incompletos'); window.history.back();</script>";
}

$conn->close();
?>