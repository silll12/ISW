<?php
session_start();
require 'db_config.php';

// SEGURIDAD UNIFICADA
if (!isset($_SESSION['admin_auth']) && !isset($_SESSION['enfe_auth'])) {
    header("Location: ../HTML/index.html");
    exit();
}

$enfermeros = $db->query("SELECT id, nombre FROM enfermeros ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
$url_retorno = isset($_SESSION['admin_auth']) ? "dashboard.php" : "panel_personal.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hoja de Enfermería | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .section-title { border-left: 5px solid var(--azul-medio); padding-left: 10px; margin-top: 25px; color: var(--azul-profundo); font-weight: bold; }
        .btn-panel-principal { background-color: #15324d; color: white !important; border-radius: 50px; padding: 8px 25px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; border: none; }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="40" class="me-2">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.1rem;">Registro Clínico</h2>
            </div>
            <a href="<?php echo $url_retorno; ?>" class="btn-panel-principal shadow-sm">
                <i class="bi bi-house-door-fill me-2"></i> Panel Principal
            </a>
        </div>
    </header>

    <main class="container mb-5">
        <div class="card border-0 shadow rounded-4 p-4 p-md-5 bg-white">
            <form action="procesar_registro_clinico.php" method="POST">
                
                <h5 class="section-title">Datos Generales</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small">PACIENTE</label>
                        <input type="text" name="nombre_paciente" class="form-control" required placeholder="Nombre del paciente">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted small">Nº CAMA</label>
                        <input type="text" name="num_cama" class="form-control" required placeholder="Ej: 204-A">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted small">FECHA</label>
                        <input type="date" name="fecha" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small">ENFERMERO RESPONSABLE</label>
                        <select name="id_enfermero" class="form-select" required>
                            <option value="">Seleccione...</option>
                            <?php foreach($enfermeros as $enf): ?>
                                <option value="<?php echo $enf['id']; ?>" <?php echo (isset($_SESSION['enfe_id']) && $_SESSION['enfe_id'] == $enf['id']) ? 'selected' : ''; ?>>
                                    <?php echo $enf['nombre']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small">TURNO</label>
                        <select name="turno" class="form-select" required>
                            <option value="Matutino">Matutino</option>
                            <option value="Vespertino">Vespertino</option>
                            <option value="Nocturno">Nocturno</option>
                        </select>
                    </div>
                </div>

                <h5 class="section-title">Signos Vitales</h5>
                <div class="row g-3">
                    <div class="col-md-3"><label class="form-label small">T/A (mmHg)</label><input type="text" name="presion_arterial" class="form-control" placeholder="120/80"></div>
                    <div class="col-md-3"><label class="form-label small">F.C. (bpm)</label><input type="text" name="frecuencia_cardiaca" class="form-control" placeholder="75"></div>
                    <div class="col-md-3"><label class="form-label small">TEMP. (°C)</label><input type="text" name="temperatura" class="form-control" placeholder="36.5"></div>
                    <div class="col-md-3"><label class="form-label small">SpO2 (%)</label><input type="text" name="saturacion_oxigeno" class="form-control" placeholder="98"></div>
                </div>

                <h5 class="section-title">Observaciones</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <textarea name="observaciones" class="form-control" rows="4" placeholder="Notas de evolución..."></textarea>
                    </div>
                </div>

                <div class="mt-5 d-flex gap-3">
                    <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm rounded-pill">GUARDAR REGISTRO</button>
                    <a href="pacientes_historial.php" class="btn btn-outline-secondary px-5 py-2 rounded-pill">VER HISTORIAL</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>