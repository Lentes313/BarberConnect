<?php
include(__DIR__ . "/../config/conexion.php");
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: Login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$sql = "
    SELECT a.id, s.name AS servicio, u.full_name AS barbero, a.starts_at, a.ends_at, a.status
    FROM appointments a
    INNER JOIN services s ON a.service_id = s.id
    INNER JOIN barbers b ON a.barber_id = b.id
    INNER JOIN users u ON b.user_id = u.id
    WHERE a.client_id = ?
    ORDER BY a.starts_at DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Citas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Mis citas agendadas</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Servicio</th>
            <th>Barbero</th>
            <th>Inicio</th>
            <th>Fin</th>
            <th>Estado</th>
        </tr>
        <?php while ($cita = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($cita['servicio']) ?></td>
                <td><?= htmlspecialchars($cita['barbero']) ?></td>
                <td><?= htmlspecialchars($cita['starts_at']) ?></td>
                <td><?= htmlspecialchars($cita['ends_at']) ?></td>
                <td><?= htmlspecialchars($cita['status']) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="cita.php">Agendar nueva cita</a></p>
</body>
</html>
