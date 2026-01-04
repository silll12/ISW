<?php
session_start();
require 'db_config.php';
if (!isset($_SESSION['admin_auth'])) { header("Location: ../HTML/index.html"); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $temario_ruta = "";
    if (isset($_FILES['temario']) && $_FILES['temario']['error'] == 0) {
        $carpeta = "../DOCUMENTOS/TEMARIOS/";
        if (!file_exists($carpeta)) mkdir($carpeta, 0777, true);
        $temario_ruta = $carpeta . time() . "_" . $_FILES['temario']['name'];
        move_uploaded_file($_FILES['temario']['tmp_name'], $temario_ruta);
    }

    $sql = "INSERT INTO cursos (titulo, descripcion, ponente, fecha_inicio, fecha_termino, cupo_maximo, creditos, temario_ruta) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $_POST['titulo'], $_POST['descripcion'], $_POST['ponente'], 
        $_POST['inicio'], $_POST['termino'], $_POST['cupo'], 
        $_POST['creditos'], $temario_ruta
    ]);

    header("Location: gestion_cursos.php");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Curso | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card border-0 shadow rounded-4 p-5 mx-auto" style="max-width: 700px;">
            <h3 class="fw-bold texto-profundo mb-4 text-center">Registrar Nuevo Curso</h3>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Título del Curso</label><input type="text" name="titulo" class="form-control" required></div>
                    <div class="col-12"><label class="form-label">Descripción</label><textarea name="descripcion" class="form-control" rows="3"></textarea></div>
                    <div class="col-md-6"><label class="form-label">Ponente</label><input type="text" name="ponente" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Cupo Máximo</label><input type="number" name="cupo" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label">Fecha Inicio</label><input type="date" name="inicio" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label">Fecha Término</label><input type="date" name="termino" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label">Créditos</label><input type="number" name="creditos" class="form-control" required></div>
                    <div class="col-12"><label class="form-label">Adjuntar Temario (PDF - Máx 5MB)</label><input type="file" name="temario" class="form-control" accept=".pdf"></div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Guardar Curso</button>
                    <a href="gestion_cursos.php" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>