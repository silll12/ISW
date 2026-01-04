<?php
session_start();
require 'db_config.php';
if (!isset($_SESSION['admin_auth'])) { header("Location: ../HTML/index.html"); exit(); }

$id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM enfermeros WHERE id = ?");
$stmt->execute([$id]);
$e = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$e) { echo "Enfermero no encontrado"; exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Enfermero | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .foto-preview { width: 150px; height: 150px; object-fit: cover; border-radius: 50%; border: 3px solid var(--azul-medio); cursor: pointer; }
        .section-title { border-left: 5px solid var(--azul-medio); padding-left: 10px; margin-top: 30px; color: var(--azul-profundo); }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="50" class="me-3">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.2rem;">Editar Información</h2>
            </div>
            <a href="lista_enfermeros.php" class="btn btn-sm btn-outline-secondary">Cancelar</a>
        </div>
    </header>

    <main class="container mb-5">
        <div class="card border-0 shadow rounded-4 p-5 bg-white">
            <form action="actualizar_enfermero.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $e['id']; ?>">
                
                <div class="text-center mb-4">
                    <img id="imgPreview" src="<?php echo $e['foto_ruta'] ? $e['foto_ruta'] : 'https://via.placeholder.com/150'; ?>" class="foto-preview mb-2" onclick="document.getElementById('foto').click()">
                    <input type="file" name="foto" id="foto" hidden accept="image/*" onchange="previewImage(event)">
                </div>

                <h5 class="section-title fw-bold">Información Personal</h5>
                <div class="row g-3">
                    <div class="col-md-12"><label class="form-label">Nombre Completo</label>
                        <input type="text" name="nombre" class="form-control" value="<?php echo $e['nombre']; ?>" required>
                    </div>
                    <div class="col-md-6"><label class="form-label">CURP</label>
                        <input type="text" name="curp" class="form-control" value="<?php echo $e['curp']; ?>" required>
                    </div>
                    <div class="col-md-6"><label class="form-label">RFC</label>
                        <input type="text" name="rfc" class="form-control" value="<?php echo $e['rfc']; ?>" required>
                    </div>
                </div>

                <div class="mt-5">
                    <button type="submit" class="btn btn-azul-redondeado px-5 py-2 fw-bold shadow-sm">GUARDAR CAMBIOS</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function(){ document.getElementById('imgPreview').src = reader.result; };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>
</html>