<?php
session_start();
require 'db_config.php';
if (!isset($_SESSION['admin_auth'])) { header("Location: ../HTML/index.html"); exit(); }

// Consulta que une la hoja con el nombre del enfermero
$sql = "SELECT h.*, e.nombre as nombre_enfermero 
        FROM hojas_enfermeria h
        JOIN enfermeros e ON h.id_enfermero = e.id 
        ORDER BY h.fecha_registro DESC";
$stmt = $db->query($sql);
$hojas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Pacientes | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .btn-panel-principal {
            background-color: #15324d;
            color: white !important;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            border: none;
        }
        .vitals-box { font-size: 0.85rem; line-height: 1.4; }
        .search-box { border-radius: 20px; padding-left: 40px; }
        .search-icon { position: absolute; left: 15px; top: 10px; color: #aaa; }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="40" class="me-2">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.1rem;">Historial de Pacientes</h2>
            </div>
            <div class="d-flex gap-2">
                <a href="hoja_enfermeria.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    <i class="bi bi-plus-circle"></i> Nuevo Registro
                </a>
                <a href="dashboard.php" class="btn-panel-principal shadow-sm">
                    <i class="bi bi-house-door-fill me-2"></i> Panel Principal
                </a>
            </div>
        </div>
    </header>

    <main class="container-fluid px-4">
        <div class="card border-0 shadow-sm p-4 rounded-4 bg-white mb-5">
            
            <div class="row mb-4">
                <div class="col-md-4 position-relative">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" id="searchInput" class="form-control search-box" placeholder="Buscar paciente o enfermero...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="pacientesTable">
                    <thead class="table-dark">
                        <tr>
                            <th>Fecha/Turno</th>
                            <th>Paciente</th>
                            <th>Ubicación</th>
                            <th>Signos Vitales</th>
                            <th>Personal Responsable</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($hojas as $h): ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?php echo date("d/m/Y", strtotime($h['fecha'])); ?></div>
                                <span class="badge bg-light text-dark border"><?php echo $h['turno']; ?></span>
                            </td>
                            <td class="text-uppercase fw-bold text-primary"><?php echo $h['nombre_paciente']; ?></td>
                            <td><span class="badge bg-secondary px-3">Cama: <?php echo $h['num_cama']; ?></span></td>
                            <td class="vitals-box">
                                <div><b>FC:</b> <?php echo $h['frecuencia_cardiaca']; ?> bpm</div>
                                <div><b>Temp:</b> <?php echo $h['temperatura']; ?> °C</div>
                                <div><b>T/A:</b> <?php echo $h['presion_arterial']; ?> mmHg</div>
                                <div><b>SpO2:</b> <?php echo $h['saturacion_oxigeno']; ?> %</div>
                            </td>
                            <td>
                                <div class="small fw-bold"><?php echo $h['nombre_enfermero']; ?></div>
                                <div class="text-muted small">Registrado: <?php echo date("H:i", strtotime($h['fecha_registro'])); ?></div>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info text-white rounded-pill px-3" 
                                        onclick="alert('OBSERVACIONES CLINICAS:\n\n<?php echo addslashes($h['observaciones']); ?>')">
                                    <i class="bi bi-eye"></i> Notas
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toUpperCase();
            let rows = document.querySelector("#pacientesTable tbody").rows;
            
            for (let i = 0; i < rows.length; i++) {
                let patientName = rows[i].cells[1].textContent.toUpperCase();
                let nurseName = rows[i].cells[4].textContent.toUpperCase();
                if (patientName.indexOf(filter) > -1 || nurseName.indexOf(filter) > -1) {
                    rows[i].style.display = "";
                } else {
                    rows[i].style.display = "none";
                }      
            }
        });
    </script>
</body>
</html>