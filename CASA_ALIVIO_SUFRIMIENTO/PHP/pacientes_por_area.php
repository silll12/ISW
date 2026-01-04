<?php
session_start();
require 'db_config.php';

// SEGURIDAD UNIFICADA: Admin o Personal
if (!isset($_SESSION['admin_auth']) && !isset($_SESSION['enfe_auth'])) {
    header("Location: ../HTML/index.html");
    exit();
}

$url_retorno = isset($_SESSION['admin_auth']) ? "dashboard.php" : "panel_personal.php";

/**
 * CONSULTA EXPLICACIÓN:
 * 1. Tomamos las hojas de enfermería (pacientes).
 * 2. Buscamos el área que tenía asignada el enfermero en la tabla 'asignaciones_area'.
 * 3. Agrupamos por área para mostrar las secciones.
 */
$sql = "SELECT h.*, e.nombre as nombre_enfermero, a.area as area_nombre
        FROM hojas_enfermeria h
        JOIN enfermeros e ON h.id_enfermero = e.id
        LEFT JOIN (
            SELECT id_enfermero, area 
            FROM asignaciones_area 
            GROUP BY id_enfermero HAVING MAX(id)
        ) a ON e.id = a.id_enfermero
        ORDER BY a.area ASC, h.fecha DESC";

$stmt = $db->query($sql);
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Agrupamos los datos en un array por Área
$pacientes_agrupados = [];
foreach ($registros as $reg) {
    $area = $reg['area_nombre'] ?? 'Área No Asignada';
    $pacientes_agrupados[$area][] = $reg;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pacientes por Área | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .btn-panel-principal { background-color: #15324d; color: white !important; border-radius: 50px; padding: 8px 25px; text-decoration: none; border: none; display: inline-flex; align-items: center; }
        .area-header { background-color: #e7f3ff; color: #0d6efd; padding: 10px 20px; border-radius: 10px; font-weight: bold; margin-bottom: 15px; border-left: 5px solid #0d6efd; }
        .paciente-card { border: none; border-radius: 15px; transition: 0.3s; background: white; }
        .paciente-card:hover { transform: scale(1.02); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .badge-cama { position: absolute; top: -10px; right: 10px; padding: 5px 15px; border-radius: 10px; font-size: 0.8rem; }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="40" class="me-2">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.1rem;">Pacientes por Área</h2>
            </div>
            <a href="<?php echo $url_retorno; ?>" class="btn-panel-principal shadow-sm">
                <i class="bi bi-house-door-fill me-2"></i> Panel Principal
            </a>
        </div>
    </header>

    <main class="container">
        <?php if(empty($pacientes_agrupados)): ?>
            <div class="text-center py-5">
                <i class="bi bi-person-x h1 text-muted"></i>
                <p class="text-muted mt-3">No hay pacientes registrados actualmente.</p>
            </div>
        <?php else: ?>
            <?php foreach($pacientes_agrupados as $area => $pacientes): ?>
                <div class="mb-5">
                    <div class="area-header d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-geo-alt-fill me-2"></i>ÁREA: <?php echo strtoupper($area); ?></span>
                        <span class="badge bg-primary rounded-pill"><?php echo count($pacientes); ?> Pacientes</span>
                    </div>
                    
                    <div class="row g-4">
                        <?php foreach($pacientes as $p): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card paciente-card shadow-sm p-3 position-relative">
                                    <span class="badge bg-dark badge-cama shadow-sm">Cama: <?php echo $p['num_cama']; ?></span>
                                    <h6 class="fw-bold text-primary mb-1 text-uppercase"><?php echo $p['nombre_paciente']; ?></h6>
                                    <p class="small text-muted mb-2">Turno: <?php echo $p['turno']; ?> | <?php echo date("d/m/y", strtotime($p['fecha'])); ?></p>
                                    
                                    <div class="bg-light p-2 rounded-3 mb-3" style="font-size: 0.8rem;">
                                        <div class="row">
                                            <div class="col-6"><b>FC:</b> <?php echo $p['frecuencia_cardiaca']; ?></div>
                                            <div class="col-6"><b>T/A:</b> <?php echo $p['presion_arterial']; ?></div>
                                            <div class="col-6"><b>Temp:</b> <?php echo $p['temperatura']; ?>°C</div>
                                            <div class="col-6"><b>SpO2:</b> <?php echo $p['saturacion_oxigeno']; ?>%</div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted"><i class="bi bi-person-badge"></i> <?php echo $p['nombre_enfermero']; ?></small>
                                        <button class="btn btn-sm btn-outline-info rounded-pill" onclick="alert('Observaciones: <?php echo addslashes($p['observaciones']); ?>')">Ver Notas</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

</body>
</html>