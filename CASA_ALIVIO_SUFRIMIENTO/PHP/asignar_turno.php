<?php
session_start();
require 'db_config.php';
if (!isset($_SESSION['admin_auth'])) { header("Location: ../HTML/index.html"); exit(); }

// Obtener enfermeros para el desplegable
$stmt = $db->query("SELECT id, nombre, identificador FROM enfermeros ORDER BY nombre ASC");
$enfermeros = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lista de turnos actualizada con la Guardia de 24 horas
$turnos = [
    "Matutino (07:00 - 14:30)", 
    "Vespertino (13:30 - 21:00)", 
    "Nocturno A (20:30 - 07:30)", 
    "Nocturno B (20:30 - 07:30)",
    "Guardia (24 horas)",
    "Jornada Acumulada (Sábados, Domingos y Festivos)"
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Turno | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="50" class="me-3">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.2rem;">Casa Alivio del Sufrimiento</h2>
            </div>
            <a href="dashboard.php" class="btn btn-sm btn-azul-redondeado"><i class="bi bi-arrow-left"></i> Volver al Panel</a>
        </div>
    </header>

    <main class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow rounded-4 p-5 bg-white">
                    <h2 class="fw-bold texto-profundo text-center mb-4">Asignación de Horario Laboral</h2>
                    
                    <form action="procesar_turno.php" method="POST">
                        <div class="mb-4 text-start">
                            <label class="form-label fw-bold">Seleccionar Enfermero/a</label>
                            <select name="id_enfermero" class="form-select form-select-lg" required>
                                <option value="">Elija un enfermero...</option>
                                <?php foreach($enfermeros as $enfe): ?>
                                    <option value="<?php echo $enfe['id']; ?>">
                                        <?php echo $enfe['nombre']; ?> (ID: <?php echo $enfe['identificador']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4 text-start">
                            <label class="form-label fw-bold">Turno de Trabajo</label>
                            <select name="turno" class="form-select form-select-lg" required>
                                <option value="">Seleccione el horario...</option>
                                <?php foreach($turnos as $t): ?>
                                    <option value="<?php echo $t; ?>"><?php echo $t; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4 text-start">
                            <label class="form-label fw-bold">Días Laborales</label>
                            <input type="text" name="dias" class="form-control form-control-lg" placeholder="Ej: Lunes, Miércoles y Viernes" required>
                        </div>

                        <button type="submit" class="btn btn-azul-redondeado w-100 py-3 fw-bold shadow-sm">GUARDAR ASIGNACIÓN</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>