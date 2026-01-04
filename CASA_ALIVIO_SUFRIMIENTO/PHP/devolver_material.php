<?php
session_start();
require 'db_config.php';

// Seguridad: Solo personal
if (!isset($_SESSION['enfe_auth'])) { header("Location: ../HTML/index.html"); exit(); }

$nombreEnfe = $_SESSION['usuario'];
$idEnfe = $_SESSION['enfe_id'];
$fechaActual = date('d-m-Y H:i');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devolución de Material | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .form-header { background-color: #f8fbff; border-bottom: 2px solid #e7f3ff; }
        .btn-panel-principal { background-color: #15324d; color: white !important; border-radius: 50px; padding: 8px 25px; text-decoration: none; border: none; display: inline-flex; align-items: center; }
        .card-form { border-radius: 20px; border: none; }
        .section-tag { color: #0d6efd; font-weight: bold; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 15px; display: block; }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="40" class="me-2">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.1rem;">Gestión de Insumos</h2>
            </div>
            <a href="panel_personal.php" class="btn-panel-principal shadow-sm">
                <i class="bi bi-house-door-fill me-2"></i> Panel Principal
            </a>
        </div>
    </header>

    <main class="container mb-5">
        <div class="card card-form shadow-sm mx-auto" style="max-width: 850px;">
            <div class="form-header p-4 text-center">
                <h4 class="fw-bold texto-profundo mb-1">Registro de Devolución de Insumos</h4>
                <p class="text-muted small mb-0">Complete los datos para reintegrar material al inventario de piso.</p>
            </div>

            <form id="devolucionForm" class="p-4 p-md-5" action="procesar_devolucion.php" method="POST">
                
                <span class="section-tag">1. Datos del Responsable</span>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted">ENFERMERO/A</label>
                        <input type="text" class="form-control bg-light" value="<?php echo $nombreEnfe; ?>" readonly>
                        <input type="hidden" name="idEnfermero" value="<?php echo $idEnfe; ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted">FECHA Y HORA</label>
                        <input type="text" class="form-control bg-light" name="fechaHora" value="<?php echo $fechaActual; ?>" readonly>
                    </div>
                </div>

                <span class="section-tag">2. Origen y Producto</span>
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label class="form-label fw-bold small text-muted">PACIENTE O ÁREA DE ORIGEN</label>
                        <input class="form-control" list="listaPacientesAreas" name="origenDevolucion" placeholder="Escriba el nombre del paciente o área..." required>
                        <datalist id="listaPacientesAreas">
                            <option value="ID Paciente 12345"></option>
                            <option value="Área de Quirófano B"></option>
                            <option value="ID Paciente 67890"></option>
                        </datalist>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-bold small text-muted">MATERIAL O MEDICAMENTO</label>
                        <input class="form-control" list="listaProductos" name="productoID" placeholder="Buscar por nombre o ID" required>
                        <datalist id="listaProductos">
                            <option value="Paracetamol 500mg"></option>
                            <option value="Gasa Estéril (unidad)"></option>
                            <option value="Jeringa 5ml"></option>
                        </datalist>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-muted">CANTIDAD</label>
                        <input type="number" class="form-control" name="cantidad" min="1" required>
                    </div>
                </div>

                <span class="section-tag">3. Control de Calidad</span>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted">NÚMERO DE LOTE</label>
                        <input type="text" class="form-control" name="lote" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted">FECHA DE CADUCIDAD</label>
                        <input type="date" class="form-control" name="fechaCaducidad" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small text-muted">MOTIVO DE DEVOLUCIÓN</label>
                        <select class="form-select" name="motivoDevolucion" required>
                            <option value="" disabled selected>Seleccione una opción</option>
                            <option value="no_utilizado">Material/Medicamento no utilizado</option> 
                            <option value="cambio_tratamiento">Cambio de tratamiento</option>
                            <option value="cancelacion_orden">Cancelación de orden</option>
                            <option value="error_dispensacion">Error de dispensación</option>
                            <option value="otro">Otro (especificar abajo)</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small text-muted">COMENTARIOS ADICIONALES</label>
                        <textarea class="form-control" rows="2" name="comentarios"></textarea>
                    </div>
                </div>

                <div class="d-grid gap-2 pt-3">
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow">
                        REGISTRAR DEVOLUCIÓN
                    </button>
                    <button type="reset" class="btn btn-link text-muted text-decoration-none small">Limpiar Formulario</button>
                </div>
            </form>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>