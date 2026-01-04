<?php
session_start();
require 'db_config.php';

// SEGURIDAD: Solo personal autenticado
if (!isset($_SESSION['enfe_auth'])) {
    header("Location: ../HTML/index.html");
    exit();
}

$idEnfermero = $_SESSION['enfe_id'];

// Consulta para obtener la asignación más reciente y datos del jefe (simulado o desde tabla si existiera)
$sql = "SELECT area, notas, fecha_asignacion 
        FROM asignaciones_area 
        WHERE id_enfermero = ? 
        ORDER BY id DESC LIMIT 1";

$stmt = $db->prepare($sql);
$stmt->execute([$idEnfermero]);
$asignacion = $stmt->fetch(PDO::FETCH_ASSOC);

// Definimos jefes por área (esto podría venir de una tabla 'jefes_area' en el futuro)
$jefes = [
    "Urgencias" => "Dr. Ricardo Méndez",
    "UCI" => "Dra. Elena Ramos",
    "Quirófano" => "Enf. Gral. Marcos Solís",
    "Hospitalización" => "Dra. Claudia Ruiz"
];

$areaActual = $asignacion['area'] ?? "Sin Asignación";
$jefeActual = $jefes[$areaActual] ?? "Por asignar";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Área de Trabajo | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .btn-panel-principal { background-color: #15324d; color: white !important; border-radius: 50px; padding: 8px 25px; text-decoration: none; border: none; display: inline-flex; align-items: center; }
        .area-card { border-radius: 25px; border: none; background: white; overflow: hidden; }
        .area-header { background: linear-gradient(45deg, #0d6efd, #003d99); color: white; padding: 40px 20px; text-align: center; }
        .info-box { border-left: 4px solid #0d6efd; background: #f8f9fa; padding: 15px; border-radius: 10px; height: 100%; }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="40" class="me-2">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.1rem;">Mi Ubicación</h2>
            </div>
            <a href="panel_personal.php" class="btn-panel-principal shadow-sm">
                <i class="bi bi-house-door-fill me-2"></i> Volver al Panel
            </a>
        </div>
    </header>

    <main class="container">
        <div class="card area-card shadow-sm mx-auto" style="max-width: 800px;">
            <div class="area-header">
                <i class="bi bi-geo-alt-fill display-1"></i>
                <h1 class="fw-bold mt-3"><?php echo strtoupper($areaActual); ?></h1>
                <p class="opacity-75">Área de Trabajo Asignada</p>
            </div>
            
            <div class="card-body p-4 p-md-5">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="info-box">
                            <label class="text-muted small fw-bold text-uppercase">Jefe de Piso / Responsable</label>
                            <h5 class="fw-bold mb-0 text-dark"><?php echo $jefeActual; ?></h5>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-box">
                            <label class="text-muted small fw-bold text-uppercase">Fecha de Asignación</label>
                            <h5 class="fw-bold mb-0 text-dark"><?php echo $asignacion['fecha_asignacion'] ?? '--'; ?></h5>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="info-box" style="border-left-color: #ffc107;">
                            <label class="text-muted small fw-bold text-uppercase">Notas e Instrucciones del Jefe</label>
                            <p class="mb-0 text-dark mt-2">
                                <?php echo !empty($asignacion['notas']) ? nl2br($asignacion['notas']) : "No hay notas adicionales para esta asignación."; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info mt-5 border-0 rounded-4 shadow-sm d-flex align-items-center">
                    <i class="bi bi-info-circle-fill h4 mb-0 me-3"></i>
                    <small>Recuerde que si ha sido rotado y su área no coincide, debe notificar de inmediato a la Jefatura de Enfermería para actualizar el sistema.</small>
                </div>
            </div>
        </div>
    </main>

</body>
</html>