<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['enfe_auth'])) { header("Location: ../HTML/index.html"); exit(); }

$nombreEnfe = $_SESSION['usuario'];
$idEnfe = $_SESSION['enfe_id'];

// Obtener historial de charlas para el listado inferior
$historial = $db->query("SELECT id, titulo, fecha, expositor FROM charlas_evidencia ORDER BY fecha DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Evidencia de Charlas | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .btn-panel-principal { background-color: #15324d; color: white !important; border-radius: 50px; padding: 8px 25px; text-decoration: none; border: none; display: inline-flex; align-items: center; }
        .form-container { border-radius: 20px; background: white; overflow: hidden; }
        .form-header { background-color: #f0f7ff; border-bottom: 1px solid #e0e6ed; }
        .section-title { border-left: 5px solid #0d6efd; padding-left: 10px; font-weight: bold; color: #15324d; margin-top: 20px; margin-bottom: 15px; }
        .charla-item { border-radius: 15px; border: 1px solid #eef2f7; transition: 0.3s; }
        .charla-item:hover { background-color: #f8fbff; }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="40" class="me-2">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.1rem;">Evidencia de Charlas</h2>
            </div>
            <a href="panel_personal.php" class="btn-panel-principal shadow-sm">
                <i class="bi bi-house-door-fill me-2"></i> Panel Principal
            </a>
        </div>
    </header>

    <main class="container mb-5">
        <div class="card form-container shadow-sm border-0 mb-5">
            <div class="form-header p-4 text-center">
                <h4 class="fw-bold mb-0">Nuevo Registro de Capacitación</h4>
                <p class="text-muted small mb-0">Complete la información y suba los archivos correspondientes.</p>
            </div>
            
            <form action="procesar_charla.php" method="POST" enctype="multipart/form-data" class="p-4 p-md-5">
                <h6 class="section-title text-uppercase">Datos de la Charla</h6>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-bold">TÍTULO DE LA CHARLA</label>
                        <input type="text" name="titulo" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">FECHA</label>
                        <input type="date" name="fecha" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">HORA</label>
                        <input type="time" name="hora" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">EXPOSITOR/A</label>
                        <input type="text" name="expositor" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">LUGAR / PLATAFORMA</label>
                        <input type="text" name="lugar" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">OBJETIVO</label>
                        <textarea name="objetivo" class="form-control" rows="2" required></textarea>
                    </div>
                </div>

                <h6 class="section-title text-uppercase mt-4">Carga de Evidencias (PDF, JPG, PNG)</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">LISTA DE ASISTENCIA</label>
                        <input type="file" name="asistencia" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">MATERIAL PRESENTADO</label>
                        <input type="file" name="material" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">REGISTRO FOTOGRÁFICO</label>
                        <input type="file" name="fotos" class="form-control">
                    </div>
                </div>

                <div class="mt-5 text-center">
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow">
                        GUARDAR REGISTRO E HISTORIAL
                    </button>
                </div>
            </form>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">Historial de Charlas Registradas</h5>
            <div class="row g-3">
                <?php foreach($historial as $h): ?>
                <div class="col-12">
                    <div class="charla-item p-3 d-flex align-items-center justify-content-between shadow-sm">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="bi bi-journal-text"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-uppercase"><?php echo $h['titulo']; ?></h6>
                                <small class="text-muted">Impartida por: <?php echo $h['expositor']; ?> | Fecha: <?php echo date("d/m/Y", strtotime($h['fecha'])); ?></small>
                            </div>
                        </div>
                        <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="alert('Funcionalidad de visualización de archivos en desarrollo.')">
                            Ver Evidencia
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php if(count($historial) == 0): ?>
                    <p class="text-center text-muted py-4">No hay charlas registradas en el historial.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

</body>
</html>