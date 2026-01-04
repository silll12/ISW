<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['enfe_auth'])) { header("Location: ../HTML/index.html"); exit(); }

$nombreEnfe = $_SESSION['usuario'];
$idEnfe = $_SESSION['enfe_id'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Incidentes | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .btn-panel-principal { background-color: #15324d; color: white !important; border-radius: 50px; padding: 8px 25px; text-decoration: none; border: none; display: inline-flex; align-items: center; }
        .form-card { border-radius: 20px; border: none; overflow: hidden; background: white; }
        .form-header-box { background-color: #fff5f5; border-bottom: 2px solid #ffe3e3; padding: 25px; text-center; }
        .data-section-title { color: #dc3545; font-weight: bold; border-left: 5px solid #dc3545; padding-left: 10px; margin: 25px 0 15px; text-transform: uppercase; font-size: 0.9rem; }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="40" class="me-2">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.1rem;">Seguridad del Paciente</h2>
            </div>
            <a href="panel_personal.php" class="btn-panel-principal shadow-sm">
                <i class="bi bi-house-door-fill me-2"></i> Panel Principal
            </a>
        </div>
    </header>

    <main class="container mb-5">
        <div class="card form-card shadow-sm mx-auto" style="max-width: 900px;">
            <div class="form-header-box text-center">
                <h4 class="fw-bold text-danger mb-1"><i class="bi bi-exclamation-octagon-fill me-2"></i>Documentación de Incidentes</h4>
                <p class="text-muted small mb-0">Reporte eventos adversos o fallas en procesos para mejora continua.</p>
            </div>

            <form action="procesar_incidente.php" method="POST" enctype="multipart/form-data" class="p-4 p-md-5">
                
                <div class="data-section-title">Datos Principales del Suceso</div>
                
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-bold">TÍTULO DEL INCIDENTE</label>
                        <input type="text" class="form-control" name="titulo" placeholder="Ej: Caída de paciente en regadera" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold">FECHA Y HORA EXACTA</label>
                        <input type="datetime-local" class="form-control" name="fecha_hora" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold">TIPO DE INCIDENTE</label>
                        <select class="form-select" name="tipo" required>
                            <option value="" selected disabled>Seleccione...</option>
                            <option value="Caída">Caída</option>
                            <option value="Error de medicación">Error de medicación</option>
                            <option value="Falla de equipo">Falla de equipo médico</option>
                            <option value="Violencia">Violencia / Agresión</option>
                            <option value="Robo">Robo / Extravío</option>
                            <option value="Otro">Otro (especificar en descripción)</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold">LUGAR ESPECÍFICO</label>
                        <input type="text" class="form-control" name="lugar" placeholder="Ej: Habitación 302, Pasillo B, UCI" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold">DESCRIPCIÓN DETALLADA (Causas, involucrados, hechos)</label>
                        <textarea class="form-control" name="description" rows="4" minlength="50" placeholder="Sea lo más descriptivo posible..." required></textarea>
                    </div>
                </div>

                <div class="data-section-title">Evidencias y Acciones Inmediatas</div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">ADJUNTAR EVIDENCIAS (Fotos/Documentos)</label>
                        <input type="file" class="form-control" name="evidencia[]" multiple>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold">ESTADO INICIAL</label>
                        <select class="form-select" name="estado" required>
                            <option value="Pendiente">Pendiente</option>
                            <option value="Revisión">Revisión</option>
                            <option value="En investigación">En investigación</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold">ACCIONES CORRECTIVAS TOMADAS AL MOMENTO</label>
                        <input type="text" class="form-control" name="acciones" placeholder="Ej: Se dio aviso a médico de guardia y se aplicó hielo">
                    </div>
                </div>

                <div class="mt-5 row g-2">
                    <div class="col-md-8">
                        <button type="submit" class="btn btn-danger btn-lg w-100 rounded-pill fw-bold shadow">
                            REGISTRAR INCIDENTE Y NOTIFICAR
                        </button>
                    </div>
                    <div class="col-md-4">
                        <button type="reset" class="btn btn-outline-secondary btn-lg w-100 rounded-pill">
                            LIMPIAR
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>

</body>
</html>