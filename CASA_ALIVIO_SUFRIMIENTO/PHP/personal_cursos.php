<?php
session_start();
require 'db_config.php';
if (!isset($_SESSION['enfe_auth'])) { header("Location: ../HTML/index.html"); exit(); }

$idEnfe = $_SESSION['enfe_id'];
$cursos = $db->query("SELECT * FROM cursos WHERE estatus != 'Finalizado' ORDER BY fecha_inicio ASC")->fetchAll(PDO::FETCH_ASSOC);

// Procesar inscripción
if(isset($_POST['inscribir'])){
    $idCurso = $_POST['id_curso'];
    $check = $db->prepare("SELECT * FROM inscripciones_cursos WHERE id_curso = ? AND id_enfermero = ?");
    $check->execute([$idCurso, $idEnfe]);
    if(!$check->fetch()){
        $ins = $db->prepare("INSERT INTO inscripciones_cursos (id_curso, id_enfermero) VALUES (?, ?)");
        $ins->execute([$idCurso, $idEnfe]);
        echo "<script>alert('Inscripción exitosa'); window.location.href='personal_cursos.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Cursos | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .btn-panel-principal { background-color: #15324d; color: white !important; border-radius: 50px; padding: 8px 25px; text-decoration: none; border: none; display: inline-flex; align-items: center; }
        .curso-card { border-radius: 20px; border: none; transition: 0.3s; }
        .curso-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="40" class="me-2">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.2rem;">Catálogo de Capacitación</h2>
            </div>
            
            <a href="panel_personal.php" class="btn-panel-principal shadow-sm">
                <i class="bi bi-house-door-fill me-2"></i> Panel Principal
            </a>
        </div>
    </header>

    <main class="container">
        <div class="row g-4">
            <?php foreach($cursos as $c): 
                $check = $db->prepare("SELECT id FROM inscripciones_cursos WHERE id_curso = ? AND id_enfermero = ?");
                $check->execute([$c['id'], $idEnfe]);
                $yaInscrito = $check->fetch();
            ?>
            <div class="col-md-4">
                <div class="card curso-card shadow-sm p-4 h-100">
                    <h5 class="fw-bold text-primary"><?php echo $c['titulo']; ?></h5>
                    <p class="small text-muted"><?php echo $c['descripcion']; ?></p>
                    <hr>
                    <p class="small mb-1"><b>Ponente:</b> <?php echo $c['ponente']; ?></p>
                    <p class="small mb-3"><b>Créditos:</b> <?php echo $c['creditos']; ?></p>
                    
                    <?php if($yaInscrito): ?>
                        <button class="btn btn-success w-100 rounded-pill disabled">
                            <i class="bi bi-check-all"></i> Inscrito
                        </button>
                    <?php else: ?>
                        <form method="POST">
                            <input type="hidden" name="id_curso" value="<?php echo $c['id']; ?>">
                            <button type="submit" name="inscribir" class="btn btn-primary w-100 rounded-pill">
                                Inscribirme
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php if(count($cursos) == 0): ?>
                <div class="text-center py-5">
                    <p class="text-muted italic">No hay cursos disponibles actualmente.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>