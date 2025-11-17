<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'barbero') {
  header("Location: Login.php");
  exit();
}

include(__DIR__ . '/config/conexion.php');

// Obtener el id del barbero asociado al usuario
$stmt = $conn->prepare("SELECT id FROM barbers WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$result = $stmt->get_result();
$barber = $result->fetch_assoc();

if (!$barber) {
    echo "<h3>🚫 No se encontró información de barbero asociada a este usuario.</h3>";
    exit;
}
$barber_id = $barber["id"];

// Obtener servicios del barbero CON is_active real
$sql_servicios = "
    SELECT bs.id, s.name, s.price, s.duration_min, bs.is_active 
    FROM barber_services bs
    INNER JOIN services s ON bs.service_id = s.id
    WHERE bs.barber_id = ?
    ORDER BY bs.is_active DESC, s.name ASC
";
$stmt_servicios = $conn->prepare($sql_servicios);
$stmt_servicios->bind_param("i", $barber_id);
$stmt_servicios->execute();
$servicios_barbero = $stmt_servicios->get_result();

// Obtener todos los servicios disponibles para agregar
$sql_todos_servicios = "
    SELECT id, name, price, duration_min 
    FROM services 
    WHERE id NOT IN (
        SELECT service_id FROM barber_services WHERE barber_id = ?
    )
    ORDER BY name ASC
";
$stmt_todos = $conn->prepare($sql_todos_servicios);
$stmt_todos->bind_param("i", $barber_id);
$stmt_todos->execute();
$servicios_disponibles = $stmt_todos->get_result();

// Manejar filtro de fecha para citas
$fecha_filtro = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');
$titulo_fecha = date("d/m/Y", strtotime($fecha_filtro));

// Obtener citas según filtro
$sql = "
    SELECT a.id, s.name AS servicio, u.full_name AS cliente, a.starts_at, a.ends_at, a.status, a.notes
    FROM appointments a
    INNER JOIN services s ON a.service_id = s.id
    INNER JOIN users u ON a.client_id = u.id
    WHERE a.barber_id = ? AND DATE(a.starts_at) = ?
    ORDER BY a.starts_at ASC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $barber_id, $fecha_filtro);
$stmt->execute();
$citas = $stmt->get_result();

// Obtener TODAS las citas del barbero para el modal
$sql_todas_citas = "
    SELECT a.id, s.name AS servicio, u.full_name AS cliente, a.starts_at, a.ends_at, a.status, a.notes
    FROM appointments a
    INNER JOIN services s ON a.service_id = s.id
    INNER JOIN users u ON a.client_id = u.id
    WHERE a.barber_id = ?
    ORDER BY a.starts_at DESC
    LIMIT 50
";
$stmt_todas = $conn->prepare($sql_todas_citas);
$stmt_todas->bind_param("i", $barber_id);
$stmt_todas->execute();
$todas_citas = $stmt_todas->get_result();

// Inicializar variables para reportes
$estadisticas = [
    'TOTAL' => 0,
    'COMPLETED' => 0,
    'CONFIRMED' => 0,
    'PENDING' => 0,
    'CANCELLED' => 0,
    'NO_SHOW' => 0,
    'CHECKED_IN' => 0
];
$ingresos_totales = 0;
$citas_semana = null;
$semana = '';
$fecha_inicio = '';
$fecha_fin = '';

// Procesar solicitud de reporte semanal
if (isset($_GET['generar_reporte'])) {
    $semana = $_GET['semana'] ?? date('Y-\WW');
    
    // Corregir el error de referencia - asignar a variables primero
    $semana_parts = explode('-W', $semana);
    $año = $semana_parts[0];
    $semana_num = $semana_parts[1];
    
    // Calcular fecha de inicio y fin de la semana
    $fecha_inicio_obj = new DateTime();
    $fecha_inicio_obj->setISODate($año, $semana_num);
    $fecha_fin_obj = clone $fecha_inicio_obj;
    $fecha_fin_obj->modify('+6 days');
    
    $fecha_inicio = $fecha_inicio_obj->format('Y-m-d');
    $fecha_fin = $fecha_fin_obj->format('Y-m-d');
    
    // Obtener citas de la semana
    $sql_reporte = "
        SELECT a.id, s.name AS servicio, u.full_name AS cliente, a.starts_at, a.ends_at, a.status, a.notes, s.price
        FROM appointments a
        INNER JOIN services s ON a.service_id = s.id
        INNER JOIN users u ON a.client_id = u.id
        WHERE a.barber_id = ? AND DATE(a.starts_at) BETWEEN ? AND ?
        ORDER BY a.starts_at ASC
    ";
    $stmt_reporte = $conn->prepare($sql_reporte);
    $stmt_reporte->bind_param("iss", $barber_id, $fecha_inicio, $fecha_fin);
    $stmt_reporte->execute();
    $citas_semana = $stmt_reporte->get_result();
    
    // Calcular estadísticas
    if ($citas_semana->num_rows > 0) {
        while ($cita = $citas_semana->fetch_assoc()) {
            $estadisticas['TOTAL']++;
            $estadisticas[$cita['status']]++;
            if ($cita['status'] == 'COMPLETED') {
                $ingresos_totales += $cita['price'];
            }
        }
        // Reiniciar el puntero para poder usar los datos nuevamente
        $citas_semana->data_seek(0);
    }
    
    // Generar CSV como alternativa a PDF
    if (isset($_GET['descargar']) && $_GET['descargar'] == 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=reporte_semanal_' . $semana . '.csv');
        
        $output = fopen('php://output', 'w');
        
        // Cabecera del CSV
        fputcsv($output, ['Reporte Semanal de Citas - BarberConnect']);
        fputcsv($output, ['Semana:', $semana . ' (' . $fecha_inicio_obj->format('d/m/Y') . ' - ' . $fecha_fin_obj->format('d/m/Y') . ')']);
        fputcsv($output, ['Barbero:', $_SESSION["user_name"]]);
        fputcsv($output, []); // Línea vacía
        
        // Estadísticas
        fputcsv($output, ['ESTADÍSTICAS DE LA SEMANA']);
        fputcsv($output, ['Total de Citas:', $estadisticas['TOTAL']]);
        fputcsv($output, ['Completadas:', $estadisticas['COMPLETED']]);
        fputcsv($output, ['Confirmadas:', $estadisticas['CONFIRMED']]);
        fputcsv($output, ['Pendientes:', $estadisticas['PENDING']]);
        fputcsv($output, ['Canceladas:', $estadisticas['CANCELLED']]);
        fputcsv($output, ['No Presentados:', $estadisticas['NO_SHOW']]);
        fputcsv($output, ['Check-in:', $estadisticas['CHECKED_IN']]);
        fputcsv($output, ['Ingresos Totales:', '$' . number_format($ingresos_totales, 2)]);
        fputcsv($output, []); // Línea vacía
        
        // Detalle de citas
        if ($citas_semana->num_rows > 0) {
            fputcsv($output, ['DETALLE DE CITAS']);
            fputcsv($output, ['Fecha', 'Hora', 'Cliente', 'Servicio', 'Precio', 'Estado', 'Notas']);
            
            while ($cita = $citas_semana->fetch_assoc()) {
                fputcsv($output, [
                    date('d/m/Y', strtotime($cita['starts_at'])),
                    date('H:i', strtotime($cita['starts_at'])),
                    $cita['cliente'],
                    $cita['servicio'],
                    '$' . number_format($cita['price'], 2),
                    $cita['status'],
                    $cita['notes'] ?? 'Sin notas'
                ]);
            }
        } else {
            fputcsv($output, ['No hay citas registradas para esta semana']);
        }
        
        fclose($output);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panel del Barbero — BarberConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --negro: #0c0c0c;
      --dorado: #c6a867;
      --gris: #9a9a9a;
      --carbon: #151515;
    }
    body {
      background: var(--negro);
      color: #f8f5ef;
      font-family: 'Montserrat', sans-serif;
    }
    .navbar {
      background: rgba(0,0,0,0.8);
      border-bottom: 1px solid rgba(198,168,103,.3);
      backdrop-filter: blur(8px);
    }
    .brand { font-family: 'Playfair Display', serif; color: #f8f5ef; }
    .brand span { color: var(--dorado); }
    .card {
      background: #111;
      border: 1px solid rgba(198,168,103,.2);
      border-radius: 14px;
      color: #fff;
    }
    .btn-gold {
      background: var(--dorado);
      color: #000;
      border-radius: 999px;
      font-weight: 600;
    }
    .btn-gold:hover {
      background: #b8964d;
    }
    .btn-outline-gold {
      border: 1px solid var(--dorado);
      color: var(--dorado);
      border-radius: 999px;
    }
    .btn-outline-gold:hover {
      background: var(--dorado);
      color: #000;
    }
    table {
      width: 100%;
      background: #151515;
      border-collapse: collapse;
    }
    th, td {
      padding: 10px;
      border: 1px solid rgba(255,255,255,0.1);
      text-align: center;
    }
    th {
      background: var(--dorado);
      color: #000;
    }
    .estado {
      font-weight: bold;
      text-transform: capitalize;
    }
    .badge-pending { background-color: #ffc107; color: #000; }
    .badge-confirmed { background-color: #198754; }
    .badge-checked_in { background-color: #0dcaf0; color: #000; }
    .badge-no_show { background-color: #dc3545; }
    .badge-cancelled { background-color: #6c757d; }
    .badge-completed { background-color: #20c997; }
    .search-box {
      background: #111;
      border: 1px solid rgba(198,168,103,.3);
      border-radius: 10px;
      padding: 20px;
    }
    .modal-content {
      background: #111;
      border: 1px solid rgba(198,168,103,.3);
      color: #fff;
    }
    .modal-header {
      border-bottom: 1px solid rgba(198,168,103,.3);
    }
    .modal-footer {
      border-top: 1px solid rgba(198,168,103,.3);
    }
    .service-card {
      background: #151515;
      border: 1px solid rgba(198,168,103,.2);
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 10px;
    }
    .service-active {
      border-left: 4px solid #198754;
    }
    .create-service-form {
      background: #151515;
      border: 1px solid rgba(198,168,103,.3);
      border-radius: 10px;
      padding: 20px;
      margin-top: 20px;
    }
    .nav-tabs .nav-link {
      color: #f8f5ef;
      border: none;
    }
    .nav-tabs .nav-link.active {
      background: var(--dorado);
      color: #000;
      border: none;
      border-radius: 8px;
    }
    .nav-tabs {
      border-bottom: 1px solid rgba(198,168,103,.3);
    }
    .citas-modal .table-responsive {
      max-height: 400px;
      overflow-y: auto;
    }
    .citas-modal .badge {
      font-size: 0.75rem;
    }
    .reporte-box {
      background: #111;
      border: 1px solid rgba(198,168,103,.3);
      border-radius: 10px;
      padding: 20px;
      margin-top: 20px;
    }
    .estadisticas-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-top: 20px;
    }
    .estadistica-card {
      background: #151515;
      border: 1px solid rgba(198,168,103,.2);
      border-radius: 10px;
      padding: 15px;
      text-align: center;
    }
    .estadistica-valor {
      font-size: 2rem;
      font-weight: bold;
      color: var(--dorado);
    }
    .estadistica-label {
      font-size: 0.9rem;
      color: #9a9a9a;
      text-transform: uppercase;
    }
    .btn-download-group {
      display: flex;
      gap: 10px;
      justify-content: center;
      flex-wrap: wrap;
    }
    .btn-download-group .btn {
      min-width: 150px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand brand" href="#"><i class="bi bi-scissors"></i> Barber<span>Connect</span></a>
    <div class="d-flex align-items-center">
      <p class="m-0 me-3">Bienvenido, <?= htmlspecialchars($_SESSION["user_name"]) ?></p> 
      <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h2 class="text-center mb-4">Panel del Barbero</h2>
  <p class="text-center text-secondary mb-5">Gestiona tus citas y mantén el control de tus servicios.</p>

  <div class="row g-4 mb-5">
    <div class="col-md-3">
      <div class="card p-4 text-center">
        <i class="bi bi-calendar2-check display-4 text-warning"></i>
        <h5 class="mt-3">Mis citas</h5>
        <p class="text-secondary">Consulta tus próximas citas con clientes.</p>
        <!-- Botón para abrir modal de todas las citas -->
        <button type="button" class="btn btn-gold btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#todasCitasModal">
          Ver citas
        </button>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-4 text-center">
        <i class="bi bi-person-gear display-4 text-warning"></i>
        <h5 class="mt-3">Servicios</h5>
        <p class="text-secondary">Actualiza tus servicios, precios y horarios.</p>
        <!-- Botón para abrir modal de servicios -->
        <button type="button" class="btn btn-gold btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#serviciosModal">
          Gestionar
        </button>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-4 text-center">
        <i class="bi bi-chat-dots display-4 text-warning"></i>
        <h5 class="mt-3">Mensajes</h5>
        <p class="text-secondary">Chatea con tus clientes o responde preguntas.</p>
        <a href="chatbot.php" class="btn btn-gold btn-sm mt-2">Ir al chat</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-4 text-center">
        <i class="bi bi-graph-up display-4 text-warning"></i>
        <h5 class="mt-3">Reportes</h5>
        <p class="text-secondary">Genera reportes detallados de tu actividad.</p>
        <!-- Botón para abrir modal de reportes -->
        <button type="button" class="btn btn-gold btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#reportesModal">
          Ver Reportes
        </button>
      </div>
    </div>
  </div>

  <!-- Modal para ver todas las citas -->
  <div class="modal fade citas-modal" id="todasCitasModal" tabindex="-1" aria-labelledby="todasCitasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-warning" id="todasCitasModalLabel">
            <i class="bi bi-calendar2-check"></i> Todas Mis Citas
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php if ($todas_citas->num_rows === 0): ?>
            <div class="text-center py-4">
              <i class="bi bi-calendar-x display-1 text-secondary"></i>
              <h4 class="text-secondary mt-3">No tienes citas registradas</h4>
              <p class="text-muted">Todavía no tienes citas programadas con clientes.</p>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-dark table-hover align-middle">
                <thead>
                  <tr>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Hora Inicio</th>
                    <th>Hora Fin</th>
                    <th>Notas</th>
                    <th>Estado</th>
                    <th>Acción</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($c = $todas_citas->fetch_assoc()): 
                    // Determinar clase del badge según el estado
                    $badge_class = 'badge-' . strtolower($c["status"]);
                    $fecha_cita = date("d/m/Y", strtotime($c["starts_at"]));
                  ?>
                    <tr>
                      <td><?= $fecha_cita ?></td>
                      <td><?= htmlspecialchars($c["cliente"]) ?></td>
                      <td><?= htmlspecialchars($c["servicio"]) ?></td>
                      <td><?= date("H:i", strtotime($c["starts_at"])) ?></td>
                      <td><?= date("H:i", strtotime($c["ends_at"])) ?></td>
                      <td><?= !empty($c["notes"]) ? htmlspecialchars($c["notes"]) : '<span class="text-muted">Sin notas</span>' ?></td>
                      <td>
                        <span class="badge <?= $badge_class ?> estado">
                          <?= htmlspecialchars($c["status"]) ?>
                        </span>
                      </td>
                      <td>
                        <form action="actualizar_estado.php" method="POST" class="d-flex gap-1">
                          <input type="hidden" name="appointment_id" value="<?= $c['id'] ?>">
                          <select name="status" class="form-select form-select-sm">
                              <option value="PENDING" <?= $c['status'] == 'PENDING' ? 'selected' : '' ?>>Pendiente</option>
                              <option value="CONFIRMED" <?= $c['status'] == 'CONFIRMED' ? 'selected' : '' ?>>Confirmada</option>
                              <option value="CHECKED_IN" <?= $c['status'] == 'CHECKED_IN' ? 'selected' : '' ?>>Check-in</option>
                              <option value="NO_SHOW" <?= $c['status'] == 'NO_SHOW' ? 'selected' : '' ?>>No se presentó</option>
                              <option value="CANCELLED" <?= $c['status'] == 'CANCELLED' ? 'selected' : '' ?>>Cancelada</option>
                              <option value="COMPLETED" <?= $c['status'] == 'COMPLETED' ? 'selected' : '' ?>>Completada</option>
                          </select>
                          <button type="submit" class="btn btn-gold btn-sm">✓</button>
                        </form>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
            <div class="mt-3 text-center">
              <small class="text-muted">Mostrando las últimas 50 citas</small>
            </div>
          <?php endif; ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>


  <!-- Modal para gestionar servicios -->
<div class="modal fade" id="serviciosModal" tabindex="-1" aria-labelledby="serviciosModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-warning" id="serviciosModalLabel">
                    <i class="bi bi-scissors"></i> Gestión de Servicios
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                
                <!-- Pestañas para diferentes acciones -->
                <ul class="nav nav-tabs mb-4" id="serviciosTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="mis-servicios-tab" data-bs-toggle="tab" data-bs-target="#mis-servicios" type="button" role="tab">
                            Mis Servicios
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="agregar-existente-tab" data-bs-toggle="tab" data-bs-target="#agregar-existente" type="button" role="tab">
                            Agregar Existente
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="crear-nuevo-tab" data-bs-toggle="tab" data-bs-target="#crear-nuevo" type="button" role="tab">
                            Crear Nuevo
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="serviciosTabsContent">
                    
                    <!-- Pestaña 1: Mis Servicios Actuales -->
                    <div class="tab-pane fade show active" id="mis-servicios" role="tabpanel">
                        <h6 class="text-warning mb-3">Mis Servicios Actuales</h6>
                        <?php if ($servicios_barbero->num_rows === 0): ?>
                            <div class="alert alert-dark text-center">
                                <i class="bi bi-info-circle"></i> No tienes servicios configurados.
                            </div>
                        <?php else: ?>
                            <div class="mb-4">
                                <?php while ($servicio = $servicios_barbero->fetch_assoc()): ?>
                                    <div class="service-card <?= $servicio['is_active'] ? 'service-active' : 'service-inactive' ?>">
                                        <div class="row align-items-center">
                                            <div class="col-md-6">
                                                <h6 class="mb-1"><?= htmlspecialchars($servicio['name']) ?></h6>
                                                <small class="text-muted">Duración: <?= $servicio['duration_min'] ?> min</small>
                                            </div>
                                            <div class="col-md-3">
                                                <strong class="text-warning">$<?= number_format($servicio['price'], 2) ?></strong>
                                            </div>
                                            <div class="col-md-3">
                                                <form action="barbero/gestionar_servicio.php" method="POST" class="d-inline">
                                                    <input type="hidden" name="barber_service_id" value="<?= $servicio['id'] ?>">
                                                    <input type="hidden" name="action" value="<?= $servicio['is_active'] ? 'deactivate' : 'activate' ?>">
                                                    <button type="submit" class="btn btn-sm <?= $servicio['is_active'] ? 'btn-outline-warning' : 'btn-outline-success' ?>">
                                                        <?= $servicio['is_active'] ? 'Desactivar' : 'Activar' ?>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Pestaña 2: Agregar Servicios Existentes -->
                    <div class="tab-pane fade" id="agregar-existente" role="tabpanel">
                        <h6 class="text-warning mb-3">Agregar Servicios Existentes</h6>
                        <?php if ($servicios_disponibles->num_rows === 0): ?>
                            <div class="alert alert-dark text-center">
                                <i class="bi bi-check-circle"></i> Ya tienes todos los servicios disponibles en el sistema.
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php while ($servicio = $servicios_disponibles->fetch_assoc()): ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="service-card">
                                            <div class="row align-items-center">
                                                <div class="col-8">
                                                    <h6 class="mb-1"><?= htmlspecialchars($servicio['name']) ?></h6>
                                                    <small class="text-muted"><?= $servicio['duration_min'] ?> min • $<?= number_format($servicio['price'], 2) ?></small>
                                                </div>
                                                <div class="col-4">
                                                    <form action="barbero/agregar_servicio.php" method="POST">
                                                        <input type="hidden" name="service_id" value="<?= $servicio['id'] ?>">
                                                        <input type="hidden" name="barber_id" value="<?= $barber_id ?>">
                                                        <button type="submit" class="btn btn-gold btn-sm w-100">
                                                            <i class="bi bi-plus"></i> Agregar
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Pestaña 3: Crear Nuevo Servicio Personalizado -->
                  <div class="tab-pane fade" id="crear-nuevo" role="tabpanel">
                      <h6 class="text-warning mb-3">Crear Nuevo Servicio Personalizado</h6>
                      <div class="create-service-form">
                          <form action="barbero/crear_servicio.php" method="POST">
                              <input type="hidden" name="barber_id" value="<?= $barber_id ?>">
                              
                              <div class="row g-3">
                                  <div class="col-md-6">
                                      <label for="nombre" class="form-label">Nombre del Servicio *</label>
                                      <input type="text" class="form-control" id="nombre" name="nombre" required 
                                            placeholder="Ej: Corte Degradado Premium">
                                  </div>
                                  
                                  <div class="col-md-6">
                                      <label for="precio" class="form-label">Precio ($) *</label>
                                      <input type="number" class="form-control" id="precio" name="precio" 
                                            step="0.01" min="0" required placeholder="Ej: 250.00">
                                  </div>
                                  
                                  <div class="col-md-6">
                                      <label for="duracion" class="form-label">Duración (minutos) *</label>
                                      <input type="number" class="form-control" id="duracion" name="duracion" 
                                            min="5" max="180" required placeholder="Ej: 45">
                                      <small class="text-muted">Duración estimada en minutos (5-180)</small>
                                  </div>
                                  
                                  <div class="col-md-6">
                                      <label for="descripcion" class="form-label">Descripción</label>
                                      <textarea class="form-control" id="descripcion" name="descripcion" 
                                                rows="1" placeholder="Descripción opcional del servicio"></textarea>
                                  </div>
                                  
                                  <div class="col-12">
                                      <button type="submit" class="btn btn-gold w-100">
                                          <i class="bi bi-plus-circle"></i> Crear Servicio Personalizado
                                      </button>
                                  </div>
                              </div>
                          </form>
                      </div>
                  </div>

                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

 <!-- Modal para reportes -->
  <div class="modal fade" id="reportesModal" tabindex="-1" aria-labelledby="reportesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-warning" id="reportesModalLabel">
            <i class="bi bi-graph-up"></i> Reportes Semanales
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="reporte-box">
            <h6 class="text-warning mb-3">Generar Reporte Semanal</h6>
            <form method="GET" action="" class="row g-3">
              <input type="hidden" name="generar_reporte" value="1">
              <div class="col-md-6">
                <label for="semana" class="form-label">Seleccionar Semana:</label>
                <input type="week" class="form-control" id="semana" name="semana" 
                       value="<?= $_GET['semana'] ?? date('Y-\WW') ?>" required>
              </div>
              <div class="col-md-6 d-flex align-items-end">
                <button type="submit" class="btn btn-gold w-100">
                  <i class="bi bi-eye"></i> Ver Reporte
                </button>
              </div>
            </form>

            <?php if (isset($_GET['generar_reporte'])): ?>
              <div class="mt-4">
                <h6 class="text-warning mb-3">
                  Reporte de la Semana <?= $semana ?>
                  <?php if ($fecha_inicio && $fecha_fin): ?>
                    <small class="text-muted">(<?= date('d/m/Y', strtotime($fecha_inicio)) ?> - <?= date('d/m/Y', strtotime($fecha_fin)) ?>)</small>
                  <?php endif; ?>
                </h6>
                
                <!-- Estadísticas -->
                <div class="estadisticas-grid">
                  <div class="estadistica-card">
                    <div class="estadistica-valor"><?= $estadisticas['TOTAL'] ?></div>
                    <div class="estadistica-label">Total Citas</div>
                  </div>
                  <div class="estadistica-card">
                    <div class="estadistica-valor"><?= $estadisticas['COMPLETED'] ?></div>
                    <div class="estadistica-label">Completadas</div>
                  </div>
                  <div class="estadistica-card">
                    <div class="estadistica-valor"><?= $estadisticas['CONFIRMED'] ?></div>
                    <div class="estadistica-label">Confirmadas</div>
                  </div>
                  <div class="estadistica-card">
                    <div class="estadistica-valor">$<?= number_format($ingresos_totales, 2) ?></div>
                    <div class="estadistica-label">Ingresos</div>
                  </div>
                </div>

                <!-- Detalle de citas -->
                <?php if ($citas_semana && $citas_semana->num_rows > 0): ?>
                  <div class="table-responsive mt-4">
                    <table class="table table-dark table-hover align-middle">
                      <thead>
                        <tr>
                          <th>Fecha</th>
                          <th>Cliente</th>
                          <th>Servicio</th>
                          <th>Hora</th>
                          <th>Precio</th>
                          <th>Estado</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php while ($cita = $citas_semana->fetch_assoc()): 
                          $badge_class = 'badge-' . strtolower($cita["status"]);
                        ?>
                          <tr>
                            <td><?= date("d/m/Y", strtotime($cita["starts_at"])) ?></td>
                            <td><?= htmlspecialchars($cita["cliente"]) ?></td>
                            <td><?= htmlspecialchars($cita["servicio"]) ?></td>
                            <td><?= date("H:i", strtotime($cita["starts_at"])) ?></td>
                            <td>$<?= number_format($cita["price"], 2) ?></td>
                            <td>
                              <span class="badge <?= $badge_class ?> estado">
                                <?= htmlspecialchars($cita["status"]) ?>
                              </span>
                            </td>
                          </tr>
                        <?php endwhile; ?>
                      </tbody>
                    </table>
                  </div>

                  <!-- Botones de descarga -->
                  <div class="mt-4 text-center">
                    <div class="btn-download-group">
                      <a href="?generar_reporte=1&semana=<?= $semana ?>&descargar=csv" 
                         class="btn btn-gold">
                        <i class="bi bi-file-earmark-spreadsheet"></i> Descargar CSV
                      </a>
                      <button class="btn btn-outline-gold" onclick="window.print()">
                        <i class="bi bi-printer"></i> Imprimir Reporte
                      </button>
                    </div>
                  </div>
                <?php else: ?>
                  <div class="text-center py-4">
                    <i class="bi bi-calendar-x display-1 text-secondary"></i>
                    <h4 class="text-secondary mt-3">No hay citas en esta semana</h4>
                  </div>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>



  <!-- 🔹 Sección de citas -->
  <div id="citas" class="mt-5">
    <div class="search-box mb-4">
      <h4 class="text-warning mb-3"><i class="bi bi-search"></i> Buscar Citas por Fecha</h4>
      <form method="GET" action="#citas" class="row g-3 align-items-end">
        <div class="col-md-6">
          <label for="fecha" class="form-label">Seleccionar fecha:</label>
          <input type="date" class="form-control" id="fecha" name="fecha" value="<?= $fecha_filtro ?>" required>
        </div>
        <div class="col-md-6">
          <button type="submit" class="btn btn-gold w-100">
            <i class="bi bi-search"></i> Buscar Citas
          </button>
        </div>
      </form>
      
      <!-- Botones de fecha rápida -->
      <div class="row mt-3">
        <div class="col-12">
          <label class="form-label">Fechas rápidas:</label>
          <div class="d-flex gap-2 flex-wrap">
            <a href="?fecha=<?= date('Y-m-d') ?>#citas" class="btn btn-outline-gold btn-sm <?= $fecha_filtro == date('Y-m-d') ? 'active' : '' ?>">
              Hoy
            </a>
            <a href="?fecha=<?= date('Y-m-d', strtotime('+1 day')) ?>#citas" class="btn btn-outline-gold btn-sm <?= $fecha_filtro == date('Y-m-d', strtotime('+1 day')) ? 'active' : '' ?>">
              Mañana
            </a>
            <a href="?fecha=<?= date('Y-m-d', strtotime('+2 days')) ?>#citas" class="btn btn-outline-gold btn-sm <?= $fecha_filtro == date('Y-m-d', strtotime('+2 days')) ? 'active' : '' ?>">
              <?= date('d/m', strtotime('+2 days')) ?>
            </a>
            <a href="?fecha=<?= date('Y-m-d', strtotime('+3 days')) ?>#citas" class="btn btn-outline-gold btn-sm <?= $fecha_filtro == date('Y-m-d', strtotime('+3 days')) ? 'active' : '' ?>">
              <?= date('d/m', strtotime('+3 days')) ?>
            </a>
          </div>
        </div>
      </div>
    </div>

    <h3 class="text-center mb-4 text-warning">
      <i class="bi bi-calendar2-event"></i> 
      Citas del <?= $titulo_fecha ?> 
      <span class="badge bg-warning text-dark ms-2"><?= $citas->num_rows ?> citas</span>
    </h3>

    <?php if ($citas->num_rows === 0): ?>
      <div class="text-center py-5">
        <i class="bi bi-calendar-x display-1 text-secondary"></i>
        <h4 class="text-secondary mt-3">No tienes citas programadas para esta fecha</h4>
        <p class="text-muted">Selecciona otra fecha para ver tus citas programadas.</p>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-dark table-hover align-middle">
          <thead>
            <tr>
              <th>Cliente</th>
              <th>Servicio</th>
              <th>Inicio</th>
              <th>Fin</th>
              <th>Notas</th>
              <th>Estado</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($c = $citas->fetch_assoc()): 
              // Determinar clase del badge según el estado
              $badge_class = 'badge-' . strtolower($c["status"]);
            ?>
              <tr>
                <td><?= htmlspecialchars($c["cliente"]) ?></td>
                <td><?= htmlspecialchars($c["servicio"]) ?></td>
                <td><?= date("H:i", strtotime($c["starts_at"])) ?></td>
                <td><?= date("H:i", strtotime($c["ends_at"])) ?></td>
                <td><?= !empty($c["notes"]) ? htmlspecialchars($c["notes"]) : '<span class="text-muted">Sin notas</span>' ?></td>
                <td>
                  <span class="badge <?= $badge_class ?> estado">
                    <?= htmlspecialchars($c["status"]) ?>
                  </span>
                </td>
                <td>
                  <form action="actualizar_estado.php" method="POST" class="d-flex gap-1">
                    <input type="hidden" name="appointment_id" value="<?= $c['id'] ?>">
                    <select name="status" class="form-select form-select-sm">
                        <option value="PENDING" <?= $c['status'] == 'PENDING' ? 'selected' : '' ?>>Pendiente</option>
                        <option value="CONFIRMED" <?= $c['status'] == 'CONFIRMED' ? 'selected' : '' ?>>Confirmada</option>
                        <option value="CHECKED_IN" <?= $c['status'] == 'CHECKED_IN' ? 'selected' : '' ?>>Check-in</option>
                        <option value="NO_SHOW" <?= $c['status'] == 'NO_SHOW' ? 'selected' : '' ?>>No se presentó</option>
                        <option value="CANCELLED" <?= $c['status'] == 'CANCELLED' ? 'selected' : '' ?>>Cancelada</option>
                        <option value="COMPLETED" <?= $c['status'] == 'COMPLETED' ? 'selected' : '' ?>>Completada</option>
                    </select>
                    <button type="submit" class="btn btn-gold btn-sm">✓</button>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>