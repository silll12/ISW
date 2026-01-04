<?php
session_start();
require 'db_config.php';
if (!isset($_SESSION['admin_auth'])) { header("Location: ../HTML/index.html"); exit(); }

// Obtener personal activo
$enfermeros = $db->query("SELECT id, nombre FROM enfermeros ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);

// Definir mes y año actual o seleccionado
$mesSel = isset($_GET['mes']) ? $_GET['mes'] : date('m');
$anioSel = isset($_GET['anio']) ? $_GET['anio'] : date('Y');
$diasMes = cal_days_in_month(CAL_GREGORIAN, $mesSel, $anioSel);

// Array de meses en español para el selector
$mesesEspanol = [
    1 => "Enero", 2 => "Febrero", 3 => "Marzo", 4 => "Abril",
    5 => "Mayo", 6 => "Junio", 7 => "Julio", 8 => "Agosto",
    9 => "Septiembre", 10 => "Octubre", 11 => "Noviembre", 12 => "Diciembre"
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Rol Mensual | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .tabla-rol { font-size: 0.8rem; }
        .dia-col { min-width: 35px; text-align: center; border: 1px solid #dee2e6; transition: 0.2s; }
        .select-turno { padding: 2px; font-size: 0.75rem; border: none; background: transparent; width: 100%; text-align: center; cursor: pointer; }
        
        /* Colores de turnos */
        .turno-M { background-color: #fff3cd; } /* Mañana */
        .turno-T { background-color: #cfe2ff; } /* Tarde */
        .turno-N { background-color: #343a40; color: white; } /* Noche */
        .turno-G { background-color: #f8d7da; } /* Guardia */
        .turno-D { background-color: #d1e7dd; } /* Descanso */
        
        /* Alerta de exceso de horas */
        .exceso-horas { background-color: #dc3545 !important; color: white !important; }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="40" class="me-2">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.1rem;">Programación de Roles</h2>
            </div>
            <a href="dashboard.php" class="btn btn-sm btn-azul-redondeado">Panel Principal</a>
        </div>
    </header>

    <main class="container-fluid px-4">
        <div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
            <form method="GET" class="row g-3 align-items-end mb-4">
                <div class="col-md-3 text-start">
                    <label class="form-label fw-bold small">SELECCIONAR MES</label>
                    <select name="mes" class="form-select">
                        <?php foreach($mesesEspanol as $num => $nombre): ?>
                            <option value="<?php echo $num; ?>" <?php if($mesSel == $num) echo 'selected'; ?>>
                                <?php echo $nombre; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Cargar Período</button>
                </div>
                <div class="col-md-7 text-end">
                    <span class="badge bg-warning text-dark me-1">M: Mañana</span>
                    <span class="badge bg-info text-dark me-1">T: Tarde</span>
                    <span class="badge bg-dark me-1">N: Noche</span>
                    <span class="badge bg-danger me-1">G: Guardia</span>
                    <span class="badge bg-success">D: Descanso</span>
                </div>
            </form>

            <form action="guardar_rol.php" method="POST">
                <input type="hidden" name="mes" value="<?php echo $mesSel; ?>">
                <input type="hidden" name="anio" value="<?php echo $anioSel; ?>">

                <div class="table-responsive">
                    <table class="table table-bordered tabla-rol align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th style="min-width: 200px;">Enfermero/a</th>
                                <?php for($i=1; $i<=$diasMes; $i++): ?>
                                    <th class="dia-col"><?php echo $i; ?></th>
                                <?php endfor; ?>
                                <th class="bg-primary text-white">Horas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($enfermeros as $enfe): ?>
                            <tr data-enfe-id="<?php echo $enfe['id']; ?>">
                                <td class="fw-bold small text-truncate"><?php echo $enfe['nombre']; ?></td>
                                <?php for($i=1; $i<=$diasMes; $i++): ?>
                                    <td class="dia-col p-0">
                                        <select name="rol[<?php echo $enfe['id']; ?>][<?php echo $i; ?>]" class="select-turno" onchange="gestionarCambio(this)">
                                            <option value="D">D</option>
                                            <option value="M">M</option>
                                            <option value="T">T</option>
                                            <option value="N">N</option>
                                            <option value="G">G</option>
                                        </select>
                                    </td>
                                <?php endfor; ?>
                                <td class="text-center fw-bold celda-horas" id="horas-<?php echo $enfe['id']; ?>">0</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-azul-redondeado px-5 py-3 shadow">
                        GUARDAR ROL DE <?php echo strtoupper($mesesEspanol[(int)$mesSel]); ?>
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        // Función unificada para manejar color y cálculo
        function gestionarCambio(select) {
            actualizarColor(select);
            calcularHorasFila(select.closest('tr'));
        }

        function actualizarColor(select) {
            // Eliminar clases anteriores de turno
            select.parentElement.classList.remove('turno-D', 'turno-M', 'turno-T', 'turno-N', 'turno-G');
            // Agregar la nueva clase
            select.parentElement.classList.add('turno-' + select.value);
        }

        function calcularHorasFila(fila) {
            const selects = fila.querySelectorAll('.select-turno');
            let total = 0;

            selects.forEach(s => {
                switch(s.value) {
                    case 'M': total += 7.5; break; // Mañana
                    case 'T': total += 7.5; break; // Tarde
                    case 'N': total += 11; break;  // Noche
                    case 'G': total += 24; break;  // Guardia 24h
                    case 'D': total += 0; break;   // Descanso
                }
            });

            const celdaTotal = fila.querySelector('.celda-horas');
            celdaTotal.innerText = total;

            // Alerta visual si supera las 200 horas (RNF1)
            if(total > 200) {
                celdaTotal.classList.add('exceso-horas');
            } else {
                celdaTotal.classList.remove('exceso-horas');
            }
        }
        
        // Inicializar al cargar la página
        document.querySelectorAll('.select-turno').forEach(s => {
            actualizarColor(s);
            if(s === s.closest('tr').querySelector('.select-turno')) {
                calcularHorasFila(s.closest('tr'));
            }
        });
    </script>
</body>
</html>