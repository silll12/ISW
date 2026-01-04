<?php
session_start();
require 'db_config.php';
if (!isset($_SESSION['admin_auth'])) { header("Location: ../HTML/index.html"); exit(); }

// Obtener lista de enfermeros para el select
$stmt = $db->query("SELECT id, nombre, identificador FROM enfermeros ORDER BY nombre ASC");
$enfermeros = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lista de áreas requeridas
$areas = ["Urgencias", "Consulta externa", "Hospitalización", "Quirófano", "UCI", "Cardiología", "Oncología", "Neurología", "Otorrinolaringología", "Ginecología"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Área | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="50" class="me-3">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.2rem;">Casa Alivio del Sufrimiento</h2>
            </div>
            <a href="dashboard.php" class="btn btn-sm btn-azul-redondeado"><i class="bi bi-arrow-left"></i> Volver</a>
        </div>
    </header>

    <main class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow rounded-4 p-5 bg-white">
                    <h2 class="fw-bold texto-profundo text-center mb-4">Asignar Área de Trabajo</h2>
                    
                    <form action="procesar_area.php" method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Seleccionar Enfermero/a</label>
                            <select name="id_enfermero" class="form-select form-select-lg" required>
                                <option value="">Elija un enfermero...</option>
                                <?php foreach($enfermeros as $enfe): ?>
                                    <option value="<?php echo $enfe['id']; ?>">
                                        <?php echo $enfe['nombre'] . " (ID: " . $enfe['identificador'] . ")"; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Área Hospitalaria</label>
                            <select name="area" class="form-select form-select-lg" required>
                                <option value="">Seleccione el área destino...</option>
                                <?php foreach($areas as $a): ?>
                                    <option value="<?php echo $a; ?>"><?php echo $a; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Observaciones (Opcional)</label>
                            <textarea name="notas" class="form-control" rows="3" placeholder="Notas adicionales sobre la asignación..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-azul-redondeado w-100 py-3 fw-bold shadow-sm">CONFIRMAR ASIGNACIÓN</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>