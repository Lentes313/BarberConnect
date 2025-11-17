<?php
include(__DIR__ . '/../config/conexion.php');
session_start();

// Verifica sesión activa
if (!isset($_SESSION["user_id"])) {
    echo "<script>alert('Debes iniciar sesión para agendar una cita.'); window.location.href='../login.php';</script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Datos enviados desde el formulario
    $barber_id = intval($_POST["barber_id"]);
    $client_id = intval($_SESSION["user_id"]);
    $service_id = intval($_POST["service_id"]);
    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];
    $notas = $_POST["notas"] ?? "";

    // Unir fecha y hora
    $starts_at = "$fecha $hora:00";

    // Obtener duración y precio del servicio
    $stmt_service = $conn->prepare("SELECT duration_min, price FROM services WHERE id = ?");
    $stmt_service->bind_param("i", $service_id);
    $stmt_service->execute();
    $res = $stmt_service->get_result()->fetch_assoc();
    $stmt_service->close();

    if (!$res) {
        echo "<script>alert(' Servicio no encontrado.'); window.history.back();</script>";
        exit;
    }

    $duration_min = intval($res["duration_min"]);
    $price_unit = floatval($res["price"]);

    // Evitar solapamiento (mismo barbero y hora)
    $check = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM appointments
        WHERE barber_id = ? 
          AND starts_at = ?
          AND status != 'CANCELLED'
    ");
    $check->bind_param("is", $barber_id, $starts_at);
    $check->execute();
    $result = $check->get_result()->fetch_assoc();
    $check->close();

    if ($result["total"] > 0) {
        echo "<script>alert('⚠️ El barbero ya tiene una cita en ese horario.'); window.history.back();</script>";
        exit;
    }

    // Generar token QR corto y único (9 caracteres aprox)
    $qr_token = 'Q' . strtoupper(bin2hex(random_bytes(4))); // p.ej. QA1B2C3D4
    $qr_valid_until = date("Y-m-d H:i:s", strtotime("+1 day"));


    // Insertar cita
    $stmt = $conn->prepare("
        INSERT INTO appointments 
        (barber_id, client_id, service_id, starts_at, duration_min, price_unit, qr_token, qr_valid_until, status, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'PENDING', ?)
    ");
    $stmt->bind_param(
        "iiisidsss",
        $barber_id,
        $client_id,
        $service_id,
        $starts_at,
        $duration_min,
        $price_unit,
        $qr_token,
        $qr_valid_until,
        $notas
    );

    if ($stmt->execute()) {
    $new_id = $stmt->insert_id;

    // Obtener info para QR
    $info = $conn->query("
        SELECT 
            c.full_name AS cliente, 
            b.full_name AS barbero, 
            s.name AS servicio
        FROM users c
        JOIN appointments a ON a.client_id = c.id
        JOIN users b ON b.id = a.barber_id
        JOIN services s ON s.id = a.service_id
        WHERE a.id = $new_id
    ")->fetch_assoc();

    // ✅ Redirección con JavaScript (no con header)
    echo "<script>
        window.location.href = '../citas/cita.php?cita=ok'
            + '&id={$new_id}'
            + '&fecha=" . urlencode($fecha) . "'
            + '&hora=" . urlencode($hora) . "'
            + '&servicio=" . urlencode($info['servicio']) . "'
            + '&cliente=" . urlencode($info['cliente']) . "'
            + '&barbero=" . urlencode($info['barbero']) . "'
            + '&redir=../index.php';
    </script>";
    exit;
    } else {
    echo "<script>alert('⚠️ Error al registrar la cita.'); window.history.back();</script>";
    }


    $stmt->close();
}
$conn->close();
?>
