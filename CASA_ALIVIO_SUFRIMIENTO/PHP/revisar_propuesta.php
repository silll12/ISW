<?php
session_start();
require 'db_config.php';
if (!isset($_SESSION['admin_auth'])) { header("Location: ../HTML/index.html"); exit(); }

$propuestas = $db->query("SELECT p.*, e.nombre FROM propuestas_asignacion p JOIN enfermeros e ON p.id_enfermero = e.id WHERE p.estado = 'Pendiente'")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Revisar Propuesta | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card border-0 shadow rounded-4 p-4">
            <h3 class="fw-bold texto-profundo mb-4">Revisión de Asignación Automática</h3>
            <p class="text-muted small">Valide la propuesta generada por el sistema antes de hacerla efectiva.</p>
            
            <form action="confirmar_asignacion.php" method="POST">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Enfermero/a</th>
                            <th>Área Destino</th>
                            <th>Justificación del Sistema</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($propuestas as $p): ?>
                        <tr>
                            <td><?php echo $p['nombre']; ?></td>
                            <td><span class="badge bg-primary px-3"><?php echo $p['area']; ?></span></td>
                            <td class="small text-muted"><i><?php echo $p['justificacion']; ?></i></td>
                            <td>
                                <select name="cambio[<?php echo $p['id']; ?>]" class="form-select form-select-sm">
                                    <option value="OK">Aprobar</option>
                                    <option value="RECHAZAR">Omitir esta asignación</option>
                                </select>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="text-end mt-4">
                    <a href="asignacion_automatica.php" class="btn btn-light rounded-pill me-2">Cancelar</a>
                    <button type="submit" class="btn btn-success px-5 rounded-pill fw-bold">APROBAR Y APLICAR CAMBIOS</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>