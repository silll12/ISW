<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['enfe_auth']) && !isset($_SESSION['admin_auth'])) {
    header("Location: ../HTML/index.html"); exit();
}

$idEnfe = $_SESSION['enfe_id'] ?? null;
$esAdmin = isset($_SESSION['admin_auth']);

$areaAsignada = "";
if (!$esAdmin) {
    $stmtArea = $db->prepare("SELECT area FROM asignaciones_area WHERE id_enfermero = ? ORDER BY id DESC LIMIT 1");
    $stmtArea->execute([$idEnfe]);
    $areaAsignada = $stmtArea->fetchColumn() ?: "General";
}

// Procesar actualización rápida de reporte/indicaciones
if (isset($_POST['actualizar_reporte'])) {
    $nuevo_reporte = $_POST['reporte_texto'];
    $id_hoja = $_POST['id_hoja'];
    $stmtUpd = $db->prepare("UPDATE hojas_enfermeria SET observaciones = ? WHERE id = ?");
    $stmtUpd->execute([$nuevo_reporte, $id_hoja]);
    echo "<script>window.location.href='reporte_piso.php';</script>";
}

// Consulta de pacientes
$query = "SELECT h.*, e.nombre as enfermero_nombre 
          FROM hojas_enfermeria h 
          JOIN enfermeros e ON h.id_enfermero = e.id 
          ORDER BY h.num_cama ASC";

$pacientes = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tablero de Control | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .pizarra-clara { background: white; padding: 30px; border-radius: 20px; border: 1px solid #e0e6ed; }
        .cama-card { background: #fcfdfe; border: 1px solid #e0e6ed; border-radius: 15px; padding: 20px; transition: 0.3s; height: 100%; }
        .cama-card:hover { border-color: #0d6efd; box-shadow: 0 5px 15px rgba(13, 110, 253, 0.1); }
        .alerta-medica { border-left: 6px solid #dc3545 !important; background: #fff8f8; }
        
        /* Estilo exacto del botón Panel Principal */
        .btn-panel-principal {
            background-color: #15324d; /* Azul muy oscuro */
            color: white !important;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: 0.3s;
            border: none;
        }
        .btn-panel-principal:hover {
            background-color: #1c4469;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .reporte-input { font-size: 0.85rem; border-radius: 10px; border: 1px solid #dce3eb; }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" width="40" class="me-2" onerror="this.src='../IMAGENES/LogoChido.png'">
                <h4 class="fw-bold mb-0 texto-profundo" style="font-size: 1.1rem;">Tablero de Piso: <?php echo $esAdmin ? "Global" : $areaAsignada; ?></h4>
            </div>
            <a href="<?php echo $esAdmin ? 'dashboard.php' : 'panel_personal.php'; ?>" class="btn-panel-principal shadow-sm">
                <i class="bi bi-house-door-fill me-2"></i> Panel Principal
            </a>
        </div>
    </header>

    <main class="container">
        <div class="pizarra-clara shadow-sm">
            <div class="row g-4">
                <?php foreach($pacientes as $p): 
                    $comorb = $p['comorbilidades'] ?? 'Ninguna';
                    $estatus = $p['estatus_paciente'] ?? 'En Observación';
                    $tieneAlerta = (stripos($comorb, 'Diabetes') !== false || stripos($comorb, 'Hiper') !== false);
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="cama-card shadow-sm <?php echo $tieneAlerta ? 'alerta-medica' : ''; ?>">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="text-primary small fw-bold">CAMA</span>
                                <h3 class="fw-bold mb-0 text-dark"><?php echo $p['num_cama']; ?></h3>
                            </div>
                            <span class="badge rounded-pill <?php echo ($estatus == 'Listo para Alta') ? 'bg-success' : 'bg-warning text-dark'; ?> p-2 px-3">
                                <?php echo $estatus; ?>
                            </span>
                        </div>
                        
                        <h6 class="text-uppercase fw-bold text-dark mb-3"><?php echo $p['nombre_paciente']; ?></h6>
                        
                        <form method="POST" class="mb-3">
                            <label class="small fw-bold text-muted mb-1">REPORTE / INDICACIONES:</label>
                            <textarea name="reporte_texto" class="form-control reporte-input mb-2" rows="3"><?php echo $p['observaciones']; ?></textarea>
                            <input type="hidden" name="id_hoja" value="<?php echo $p['id']; ?>">
                            <button type="submit" name="actualizar_reporte" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="bi bi-pencil-square"></i> Guardar Reporte
                            </button>
                        </form>

                        <?php if($comorb !== 'Ninguna' && !empty($comorb)): ?>
                        <div class="bg-danger-subtle p-2 rounded-3 text-danger small fw-bold mt-2">
                            <i class="bi bi-exclamation-triangle-fill"></i> ALERTAS: <?php echo $comorb; ?>
                        </div>
                        <?php endif; ?>

                        <div class="mt-4 pt-2 border-top small text-muted">
                            <i class="bi bi-person-badge"></i> Resp: <?php echo $p['enfermero_nombre']; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php if(empty($pacientes)): ?>
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-clipboard-x display-4 text-muted"></i>
                        <p class="text-muted mt-2">No hay pacientes registrados en este momento.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script>
        setTimeout(() => { 
            if(document.activeElement.tagName !== 'TEXTAREA') {
                location.reload(); 
            }
        }, 60000);
    </script>
</body>
</html>