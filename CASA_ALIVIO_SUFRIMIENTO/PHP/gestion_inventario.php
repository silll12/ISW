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
    <title>Inventario | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .btn-panel-principal { background-color: #15324d; color: white !important; border-radius: 50px; padding: 8px 25px; text-decoration: none; border: none; display: inline-flex; align-items: center; }
        .form-card { border-radius: 20px; border: none; overflow: hidden; background: white; }
        .form-header-box { background-color: #f0f7ff; border-bottom: 2px solid #e7f3ff; padding: 25px; }
        .data-section-title { color: #0d6efd; font-weight: bold; border-left: 5px solid #0d6efd; padding-left: 10px; margin: 25px 0 15px; text-transform: uppercase; font-size: 0.9rem; }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="40" class="me-2">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.1rem;">Suministros y Farmacia</h2>
            </div>
            <a href="panel_personal.php" class="btn-panel-principal shadow-sm">
                <i class="bi bi-house-door-fill me-2"></i> Panel Principal
            </a>
        </div>
    </header>

    <main class="container mb-5">
        <div class="card form-card shadow-sm mx-auto" style="max-width: 900px;">
            <div class="form-header-box text-center">
                <h4 class="fw-bold texto-profundo mb-1">Control de Insumos y Medicamentos</h4>
                <p class="text-muted small mb-0">Registre el flujo de materiales para garantizar el abasto del piso.</p>
            </div>

            <form action="procesar_inventario.php" method="POST" class="p-4 p-md-5">
                
                <div class="data-section-title">Registro de Movimiento</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">TIPO DE MOVIMIENTO</label>
                        <select class="form-select" name="tipo_movimiento" required>
                            <option value="" selected disabled>Seleccione...</option>
                            <option value="Entrada">Entrada (Ingreso al almacén)</option>
                            <option value="Salida">Salida (Dispensación)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">INSUMO / MEDICAMENTO</label>
                        <input type="text" class="form-control" name="nombre_insumo" placeholder="Nombre y presentación" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">CANTIDAD</label>
                        <input type="number" class="form-control" name="cantidad" min="1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">NÚMERO DE LOTE</label>
                        <input type="text" class="form-control" name="lote" placeholder="Trazabilidad" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">UNIDAD DE MEDIDA</label>
                        <input type="text" class="form-control" name="unidad_medida" placeholder="Ej: Tabletas, Cajas" required>
                    </div>
                </div>

                <div class="data-section-title">Detalles de Control</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">FECHA DE CADUCIDAD</label>
                        <input type="date" class="form-control" name="fecha_caducidad" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">DESTINO (Solo para salidas)</label>
                        <input type="text" class="form-control" name="destino" placeholder="Paciente o Área de destino">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">PUNTO DE RE-ORDEN (Stock Mínimo)</label>
                        <input type="number" class="form-control" name="stock_minimo" placeholder="Cantidad para alerta automática">
                    </div>
                </div>

                <div class="mt-5 row g-2">
                    <div class="col-md-8">
                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold shadow">
                            REGISTRAR MOVIMIENTO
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