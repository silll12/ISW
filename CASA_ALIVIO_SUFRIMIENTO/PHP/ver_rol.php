<?php
session_start();
require 'db_config.php';
if (!isset($_SESSION['admin_auth'])) { header("Location: ../HTML/index.html"); exit(); }

$mesSel = isset($_GET['mes']) ? $_GET['mes'] : date('m');
$anioSel = isset($_GET['anio']) ? $_GET['anio'] : date('Y');
$areaFiltro = isset($_GET['area']) ? $_GET['area'] : '';

$diasMes = cal_days_in_month(CAL_GREGORIAN, $mesSel, $anioSel);
$meses = [1=>"Enero", 2=>"Febrero", 3=>"Marzo", 4=>"Abril", 5=>"Mayo", 6=>"Junio", 7=>"Julio", 8=>"Agosto", 9=>"Septiembre", 10=>"Octubre", 11=>"Noviembre", 12=>"Diciembre"];

// Consulta para obtener enfermeros y sus áreas
$sql = "SELECT e.id, e.nombre, a.area 
        FROM enfermeros e 
        LEFT JOIN (SELECT id_enfermero, area FROM asignaciones_area GROUP BY id_enfermero HAVING MAX(id)) a ON e.id = a.id_enfermero";
if ($areaFiltro) $sql .= " WHERE a.area = '$areaFiltro'";
$enfermeros = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Obtener los turnos del mes
$roles_raw = $db->query("SELECT * FROM roles_mensuales WHERE mes = $mesSel AND anio = $anioSel")->fetchAll(PDO::FETCH_ASSOC);
$roles = [];
foreach($roles_raw as $r) { $roles[$r['id_enfermero']][$r['dia']] = $r['turno']; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultar Rol | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .turno-M { background-color: #fff3cd; color: #856404; }
        .turno-T { background-color: #cfe2ff; color: #084298; }
        .turno-N { background-color: #212529; color: white; }
        .turno-G { background-color: #f8d7da; color: #842029; font-weight: bold; }
        .turno-D { background-color: #d1e7dd; color: #0f5132; }
        .table-fixed-column { position: sticky; left: 0; background: white; z-index: 5; border-right: 2px solid #dee2e6 !important; }
        
        /* Estilo exacto para el botón Panel Principal de la imagen */
        .btn-panel-principal {
            background-color: #15324d; /* Azul muy oscuro casi negro */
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
        
        @media print { .no-print { display: none; } }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4 no-print">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="40" class="me-2">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.1rem;">Consulta de Roles</h2>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <a href="dashboard.php" class="btn-panel-principal shadow-sm">
                    <i class="bi bi-house-door-fill me-2"></i> Panel Principal
                </a>
                <button onclick="window.print()" class="btn btn-sm btn-dark rounded-pill px-3 py-2">
                    <i class="bi bi-printer"></i> Imprimir
                </button>
            </div>
        </div>
    </header>

    <main class="container-fluid px-4">
        <div class="card border-0 shadow-sm p-4 rounded-4 mb-5 bg-white">
            
            <form method="GET" class="row g-3 mb-4 no-print">
                <div class="col-md-3 text-start">
                    <label class="form-label small fw-bold">MES</label>
                    <select name="mes" class="form-select">
                        <?php foreach($meses as $num => $nom): ?>
                            <option value="<?php echo $num; ?>" <?php echo $mesSel == $num ? 'selected':''; ?>><?php echo $nom; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 text-start">
                    <label class="form-label small fw-bold">FILTRAR ÁREA</label>
                    <select name="area" class="form-select">
                        <option value="">Todas las áreas</option>
                        <option value="Urgencias" <?php echo $areaFiltro=='Urgencias'?'selected':''; ?>>Urgencias</option>
                        <option value="UCI" <?php echo $areaFiltro=='UCI'?'selected':''; ?>>UCI</option>
                        <option value="Quirófano" <?php echo $areaFiltro=='Quirófano'?'selected':''; ?>>Quirófano</option>
                        <option value="Hospitalización" <?php echo $areaFiltro=='Hospitalización'?'selected':''; ?>>Hospitalización</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill">Consultar</button>
                </div>
            </form>

            <h4 class="texto-profundo fw-bold mb-3 text-center">
                Rol de Turnos: <?php echo $meses[(int)$mesSel] . " " . $anioSel; ?>
            </h4>

            <div class="table-responsive shadow-sm rounded border">
                <table class="table table-bordered align-middle text-center mb-0" style="font-size: 0.8rem;">
                    <thead class="table-dark">
                        <tr>
                            <th class="table-fixed-column">Enfermero/a</th>
                            <th>Área</th>
                            <?php for($i=1; $i<=$diasMes; $i++): ?>
                                <th style="min-width: 35px;"><?php echo $i; ?></th>
                            <?php endfor; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($enfermeros as $enfe): ?>
                        <tr>
                            <td class="table-fixed-column fw-bold text-start bg-light"><?php echo $enfe['nombre']; ?></td>
                            <td class="small"><?php echo $enfe['area'] ?? 'S/A'; ?></td>
                            <?php for($i=1; $i<=$diasMes; $i++): 
                                $t = $roles[$enfe['id']][$i] ?? '-'; ?>
                                <td class="turno-<?php echo $t; ?>"><?php echo $t; ?></td>
                            <?php endfor; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4 row no-print">
                <div class="col-md-12">
                    <div class="d-flex flex-wrap gap-3 small fw-bold justify-content-center">
                        <span><i class="bi bi-square-fill text-warning"></i> M: 07:00-14:30</span>
                        <span><i class="bi bi-square-fill text-primary"></i> T: 13:30-21:00</span>
                        <span><i class="bi bi-square-fill text-dark"></i> N: 20:30-07:30</span>
                        <span><i class="bi bi-square-fill text-danger"></i> G: 24 Horas</span>
                        <span><i class="bi bi-square-fill text-success"></i> D: Descanso</span>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>