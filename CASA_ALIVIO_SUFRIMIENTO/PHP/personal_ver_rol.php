<?php
session_start();
require 'db_config.php';

// SEGURIDAD: Solo personal autenticado
if (!isset($_SESSION['enfe_auth']) || $_SESSION['enfe_auth'] !== true) {
    header("Location: ../HTML/index.html");
    exit();
}

$idEnfermero = $_SESSION['enfe_id'];
$mesSel = isset($_GET['mes']) ? $_GET['mes'] : date('m');
$anioSel = isset($_GET['anio']) ? $_GET['anio'] : date('Y');

$diasMes = cal_days_in_month(CAL_GREGORIAN, $mesSel, $anioSel);
$meses = [1=>"Enero", 2=>"Febrero", 3=>"Marzo", 4=>"Abril", 5=>"Mayo", 6=>"Junio", 7=>"Julio", 8=>"Agosto", 9=>"Septiembre", 10=>"Octubre", 11=>"Noviembre", 12=>"Diciembre"];

// Obtener los turnos de este enfermero específico
$stmt = $db->prepare("SELECT dia, turno FROM roles_mensuales WHERE id_enfermero = ? AND mes = ? AND anio = ?");
$stmt->execute([$idEnfermero, $mesSel, $anioSel]);
$misTurnos = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // Retorna array [dia => turno]
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Rol de Turnos | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .calendario-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 15px; }
        .dia-card { border-radius: 15px; padding: 15px; text-align: center; border: 1px solid #eee; background: white; transition: 0.3s; }
        
        /* Colores por turno */
        .turno-M { border-top: 5px solid #ffc107; background: #fffdf5; } /* Mañana */
        .turno-T { border-top: 5px solid #0d6efd; background: #f5f9ff; } /* Tarde */
        .turno-N { border-top: 5px solid #212529; background: #f8f9fa; } /* Noche */
        .turno-G { border-top: 5px solid #dc3545; background: #fff5f5; } /* Guardia */
        .turno-D { border-top: 5px solid #198754; background: #f5fff9; } /* Descanso */
        
        .simbolo-item { display: flex; align-items: center; font-size: 0.85rem; font-weight: 600; }
        .color-punto { width: 12px; height: 12px; border-radius: 50%; margin-right: 8px; }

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
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="40" class="me-2">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.1rem;">Mi Calendario Laboral</h2>
            </div>
            <a href="panel_personal.php" class="btn-panel-principal shadow-sm">
                <i class="bi bi-house-door-fill me-2"></i> Volver al Panel
            </a>
        </div>
    </header>

    <main class="container">
        <div class="card border-0 shadow-sm p-4 rounded-4 bg-white mb-5">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0 text-primary"><?php echo $meses[(int)$mesSel] . " " . $anioSel; ?></h4>
                <form method="GET" class="d-flex gap-2">
                    <select name="mes" class="form-select form-select-sm">
                        <?php foreach($meses as $num => $nom): ?>
                            <option value="<?php echo $num; ?>" <?php echo $mesSel == $num ? 'selected':''; ?>><?php echo $nom; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary px-3">Ver</button>
                </form>
            </div>

            <div class="bg-light p-3 rounded-4 mb-4">
                <div class="row g-3 justify-content-center">
                    <div class="col-auto simbolo-item">
                        <div class="color-punto bg-warning"></div> M: Mañana (07:00 - 14:30)
                    </div>
                    <div class="col-auto simbolo-item">
                        <div class="color-punto bg-primary"></div> T: Tarde (13:30 - 21:00)
                    </div>
                    <div class="col-auto simbolo-item">
                        <div class="color-punto bg-dark"></div> N: Noche (20:30 - 07:30)
                    </div>
                    <div class="col-auto simbolo-item">
                        <div class="color-punto bg-danger"></div> G: Guardia (24 Horas)
                    </div>
                    <div class="col-auto simbolo-item">
                        <div class="color-punto bg-success"></div> D: Descanso
                    </div>
                </div>
            </div>

            <div class="calendario-grid">
                <?php for($i=1; $i<=$diasMes; $i++): 
                    $t = $misTurnos[$i] ?? '-';
                    $clase = ($t != '-') ? "turno-$t" : "";
                ?>
                <div class="dia-card shadow-sm <?php echo $clase; ?>">
                    <span class="text-muted small d-block">Día</span>
                    <span class="h4 fw-bold"><?php echo $i; ?></span>
                    <hr class="my-2 opacity-25">
                    <span class="badge <?php echo ($t=='-')?'bg-light text-muted':'bg-dark'; ?> rounded-pill">
                        <?php echo ($t=='-') ? 'S/A' : $t; ?>
                    </span>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </main>

</body>
</html>