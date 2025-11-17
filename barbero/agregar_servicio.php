<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'barbero') {
    header("Location: ../Login.php");
    exit();
}

include(__DIR__ . '/../config/conexion.php');

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['service_id'], $_POST['barber_id'])) {
    $service_id = intval($_POST['service_id']);
    $barber_id = intval($_POST['barber_id']);
    
    // Verificar si ya existe
    $check_stmt = $conn->prepare("SELECT id FROM barber_services WHERE barber_id = ? AND service_id = ?");
    $check_stmt->bind_param("ii", $barber_id, $service_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows === 0) {
        // Insertar nuevo servicio para el barbero
        $insert_stmt = $conn->prepare("INSERT INTO barber_services (barber_id, service_id, is_active) VALUES (?, ?, 1)");
        $insert_stmt->bind_param("ii", $barber_id, $service_id);
        
        if ($insert_stmt->execute()) {
            echo "<script>alert('✅ Servicio agregado correctamente'); window.history.back();</script>";
        } else {
            echo "<script>alert('❌ Error al agregar el servicio'); window.history.back();</script>";
        }
        
        $insert_stmt->close();
    } else {
        echo "<script>alert('⚠️ Este servicio ya está en tu lista'); window.history.back();</script>";
    }
    
    $check_stmt->close();
} else {
    echo "<script>alert('Datos incompletos'); window.history.back();</script>";
}

$conn->close();
?>