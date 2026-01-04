<?php
session_start();
require 'db_config.php';
$stmt = $db->query("SELECT * FROM enfermeros");
$enfermeros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Personal Registrado | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/estilos.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card border-0 shadow p-4 rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold texto-profundo">Personal de Enfermería Registrado</h2>
                <a href="registrar_enfermero.php" class="btn btn-azul-redondeado">+ Nuevo Registro</a>
            </div>

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Foto</th>
                        <th>Nombre</th>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($enfermeros as $e): ?>
                    <tr>
                        <td><img src="<?php echo $e['foto_ruta']; ?>" width="50" height="50" class="rounded-circle shadow-sm"></td>
                        <td class="fw-bold"><?php echo $e['nombre']; ?></td>
                        <td><span class="badge bg-secondary"><?php echo $e['identificador']; ?></span></td>
                        <td><?php echo $e['usuario']; ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>