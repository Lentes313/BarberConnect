<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'barbero') {
    header("Location: ../Login.php");
    exit();
}

include(__DIR__ . '/../config/conexion.php');

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['barber_service_id'], $_POST['action'])) {
    $barber_service_id = intval($_POST['barber_service_id']);
    $action = $_POST['action'];
    
    // Verificar si el servicio pertenece al barbero actual
    $check_stmt = $conn->prepare("SELECT bs.id FROM barber_services bs INNER JOIN barbers b ON bs.barber_id = b.id WHERE bs.id = ? AND b.user_id = ?");
    $check_stmt->bind_param("ii", $barber_service_id, $_SESSION['user_id']);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $is_active = ($action === 'activate') ? 1 : 0;
        
        $update_stmt = $conn->prepare("UPDATE barber_services SET is_active = ? WHERE id = ?");
        $update_stmt->bind_param("ii", $is_active, $barber_service_id);
        
        if ($update_stmt->execute()) {
            $estado = $is_active ? 'activado' : 'desactivado';
            echo "<script>alert('✅ Servicio $estado correctamente'); window.history.back();</script>";
        } else {
            echo "<script>alert('❌ Error al actualizar el servicio'); window.history.back();</script>";
        }
        
        $update_stmt->close();
    } else {
        echo "<script>alert('⚠️ No tienes permiso para gestionar este servicio'); window.history.back();</script>";
    }
    
    $check_stmt->close();
} else {
    echo "<script>alert('Datos incompletos'); window.history.back();</script>";
}

$conn->close();
?>