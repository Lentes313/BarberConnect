<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'barbero') {
    header("Location: ../Login.php");
    exit();
}

include(__DIR__ . '/../config/conexion.php');

// DEBUG: Verificar que estamos recibiendo los datos
error_log("=== CREAR_SERVICIO.PHP EJECUTÁNDOSE ===");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['barber_id'], $_POST['nombre'], $_POST['precio'], $_POST['duracion'])) {
    
    $barber_id = intval($_POST['barber_id']);
    $nombre = trim($_POST['nombre']);
    $precio = floatval($_POST['precio']);
    $duracion = intval($_POST['duracion']);
    $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
    
    error_log("Datos procesados: barber_id=$barber_id, nombre=$nombre, precio=$precio, duracion=$duracion");
    
    // Validaciones básicas
    if (empty($nombre) || $precio <= 0 || $duracion < 5 || $duracion > 180) {
        $error = "Por favor, completa todos los campos correctamente";
        error_log("ERROR: $error");
        echo "<script>alert('$error'); window.history.back();</script>";
        exit;
    }
    
    // Iniciar transacción
    $conn->begin_transaction();
    
    try {
        // 1. Insertar en services
        $insert_service_stmt = $conn->prepare("INSERT INTO services (name, price, duration_min, description, is_active) VALUES (?, ?, ?, ?, 1)");
        $insert_service_stmt->bind_param("sdis", $nombre, $precio, $duracion, $descripcion);
        
        if (!$insert_service_stmt->execute()) {
            throw new Exception("Error al crear servicio: " . $conn->error);
        }
        
        $nuevo_service_id = $conn->insert_id;
        error_log("Nuevo servicio creado con ID: $nuevo_service_id");
        
        // 2. Insertar en barber_services
        $insert_barber_service_stmt = $conn->prepare("INSERT INTO barber_services (barber_id, service_id, is_active) VALUES (?, ?, 1)");
        $insert_barber_service_stmt->bind_param("ii", $barber_id, $nuevo_service_id);
        
        if (!$insert_barber_service_stmt->execute()) {
            throw new Exception("Error al asignar servicio al barbero: " . $conn->error);
        }
        
        // Confirmar transacción
        $conn->commit();
        
        $mensaje = "✅ Servicio '$nombre' creado y asignado correctamente";
        error_log("SUCCESS: $mensaje");
        echo "<script>alert('$mensaje'); window.location.href = '../panel_barbero.php';</script>";
        
    } catch (Exception $e) {
        $conn->rollback();
        $error = "❌ Error: " . $e->getMessage();
        error_log("ERROR: $error");
        echo "<script>alert('$error'); window.history.back();</script>";
    }
    
    if (isset($insert_service_stmt)) $insert_service_stmt->close();
    if (isset($insert_barber_service_stmt)) $insert_barber_service_stmt->close();
    
} else {
    $error = "Datos incompletos. Campos recibidos: " . implode(', ', array_keys($_POST));
    error_log("ERROR: $error");
    echo "<script>alert('$error'); window.history.back();</script>";
}

$conn->close();
?>