<?php
session_start();
require 'db_config.php';

// Seguridad: Solo admin puede ver esto
if (!isset($_SESSION['admin_auth'])) { header("Location: ../HTML/index.html"); exit(); }

/** * Consulta SQL Avanzada:
 * Selecciona al enfermero y une (LEFT JOIN) las últimas asignaciones de área y turno.
 */
$query = "SELECT e.*, a.area, t.turno, t.dias_laborales 
          FROM enfermeros e 
          LEFT JOIN (
              SELECT id_enfermero, area 
              FROM asignaciones_area 
              GROUP BY id_enfermero 
              HAVING MAX(id)
          ) a ON e.id = a.id_enfermero 
          LEFT JOIN (
              SELECT id_enfermero, turno, dias_laborales 
              FROM asignaciones_turno 
              GROUP BY id_enfermero 
              HAVING MAX(id)
          ) t ON e.id = t.id_enfermero
          ORDER BY e.id DESC";

$stmt = $db->query($query);
$enfermeros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Personal Registrado | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .tabla-contenedor { background: white; border-radius: 20px; overflow: hidden; }
        .foto-lista { width: 45px; height: 45px; object-fit: cover; border-radius: 50%; border: 2px solid var(--azul-claro); }
        .btn-accion { border-radius: 8px; transition: 0.3s; }
        
        /* Estilos para etiquetas de Área y Turno */
        .badge-area { 
            background-color: #e7f3ff; 
            color: #0d6efd; 
            border: 1px solid #cfe2ff;
            padding: 5px 10px;
            font-size: 0.75rem;
        }
        .badge-turno { 
            background-color: #f0fdf4; 
            color: #16a34a; 
            border: 1px solid #dcfce7;
            padding: 5px 10px;
            font-size: 0.75rem;
        }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="50" class="me-3">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.2rem;">Gestión de Personal</h2>
            </div>
            <a href="dashboard.php" class="btn btn-sm btn-azul-redondeado"><i class="bi bi-house-door"></i> Panel Principal</a>
        </div>
    </header>

    <main class="container">
        <div class="card border-0 shadow-sm p-4 tabla-contenedor">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold texto-profundo mb-0">Enfermeros/as Registrados</h3>
                <span class="badge bg-primary rounded-pill"><?php echo count($enfermeros); ?> Registros</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Perfil</th>
                            <th>Nombre Completo</th>
                            <th>ID / Usuario</th>
                            <th>Área y Turno</th>
                            <th>Contacto Emergencia</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($enfermeros as $e): ?>
                        <tr>
                            <td>
                                <img src="<?php echo $e['foto_ruta'] ? $e['foto_ruta'] : 'https://via.placeholder.com/50'; ?>" class="foto-lista shadow-sm">
                            </td>
                            <td>
                                <div class="fw-bold"><?php echo $e['nombre']; ?></div>
                                <small class="text-muted"><?php echo $e['email']; ?></small>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark mb-1"><?php echo $e['identificador']; ?></span><br>
                                <small class="fw-semibold">User: <?php echo $e['usuario']; ?></small>
                            </td>
                            <td>
                                <div class="mb-1">
                                    <?php if ($e['area']): ?>
                                        <span class="badge rounded-pill badge-area">
                                            <i class="bi bi-geo-alt-fill"></i> <?php echo $e['area']; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted small"><i>Sin área</i></span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <?php if ($e['turno']): ?>
                                        <span class="badge rounded-pill badge-turno">
                                            <i class="bi bi-clock-history"></i> <?php echo $e['turno']; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted small"><i>Sin turno</i></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-bold text-dark"><?php echo $e['nombre_emergencia']; ?></div>
                                <div class="small text-primary"><i class="bi bi-telephone-fill small"></i> <?php echo $e['tel_emergencia']; ?></div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="editar_enfermero.php?id=<?php echo $e['id']; ?>" class="btn btn-sm btn-outline-primary btn-accion me-1" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button onclick="eliminarEnfermero(<?php echo $e['id']; ?>)" class="btn btn-sm btn-outline-danger btn-accion" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(count($enfermeros) == 0): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-people h1 d-block mb-3 opacity-25"></i>
                                No hay personal registrado todavía.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        function eliminarEnfermero(id) {
            if(confirm('¿Está seguro de eliminar este registro? Esta acción borrará también sus áreas y turnos asignados.')) {
                window.location.href = 'eliminar_enfermero.php?id=' + id;
            }
        }
    </script>
</body>
</html>