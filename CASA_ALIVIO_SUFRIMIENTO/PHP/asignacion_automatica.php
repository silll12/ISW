<?php
session_start();
require 'db_config.php';
if (!isset($_SESSION['admin_auth'])) { header("Location: ../HTML/index.html"); exit(); }

// RF2: Obtener carga de trabajo (Ejemplo: número de pacientes registrados en las últimas 24h)
$carga_trabajo = $db->query("SELECT id_enfermero, COUNT(*) as total FROM hojas_enfermeria GROUP BY id_enfermero")->fetchAll(PDO::FETCH_KEY_PAIR);

// RF1: Obtener personal disponible
$enfermeros = $db->query("SELECT id, nombre FROM enfermeros")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignación Automática | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .btn-panel-principal { background-color: #15324d; color: white !important; border-radius: 50px; padding: 8px 25px; text-decoration: none; border: none; }
        .config-card { border-left: 5px solid var(--azul-medio); }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="40" class="me-2">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.1rem;">Motor de Asignación Inteligente</h2>
            </div>
            <a href="dashboard.php" class="btn-panel-principal shadow-sm">
                <i class="bi bi-house-door-fill me-2"></i> Panel Principal
            </a>
        </div>
    </header>

    <main class="container mb-5">
        <div class="card border-0 shadow-sm p-4 rounded-4 bg-white mb-4 config-card">
            <h5 class="fw-bold texto-profundo mb-3"><i class="bi bi-gear-fill me-2"></i>Criterios de Algoritmo</h5>
            <form action="generar_propuesta.php" method="POST" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Ratio Paciente/Enfermero</label>
                    <input type="number" name="ratio" class="form-control" value="6" min="1">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Área Crítica (RX0)</label>
                    <select name="area_critica" class="form-select">
                        <option value="UCI">UCI (Cuidados Intensivos)</option>
                        <option value="Urgencias">Urgencias</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Turno a Procesar</label>
                    <select name="turno" class="form-select">
                        <option value="Matutino">Matutino</option>
                        <option value="Vespertino">Vespertino</option>
                        <option value="Nocturno">Nocturno</option>
                    </select>
                </div>
                <div class="col-12 mt-4 text-center">
                    <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow">
                        <i class="bi bi-cpu-fill me-2"></i> GENERAR PROPUESTA AUTOMÁTICA
                    </button>
                </div>
            </form>
        </div>

        <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
            <h5 class="fw-bold texto-profundo mb-3">Monitor de Carga Actual (RF2)</h5>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>Enfermero/a</th>
                            <th>Pacientes Asignados</th>
                            <th>Estado de Carga (RX1)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($enfermeros as $enf): 
                            $total = $carga_trabajo[$enf['id']] ?? 0;
                            $porcentaje = ($total / 6) * 100; // Basado en ratio de 6
                            $color = ($porcentaje > 100) ? 'danger' : 'success';
                        ?>
                        <tr>
                            <td><?php echo $enf['nombre']; ?></td>
                            <td><?php echo $total; ?></td>
                            <td>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-<?php echo $color; ?>" role="progressbar" style="width: <?php echo $porcentaje; ?>%"></div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>