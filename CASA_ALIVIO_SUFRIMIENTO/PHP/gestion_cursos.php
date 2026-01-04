<?php
session_start();
require 'db_config.php';
if (!isset($_SESSION['admin_auth'])) { header("Location: ../HTML/index.html"); exit(); }

$cursos = $db->query("SELECT * FROM cursos ORDER BY fecha_inicio DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Capacitación | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .btn-panel-principal { background-color: #15324d; color: white !important; border-radius: 50px; padding: 8px 25px; text-decoration: none; display: inline-flex; align-items: center; border: none; }
        .curso-card { transition: 0.3s; border: none; border-left: 5px solid var(--azul-medio); background: white; }
        .inscrito-item { font-size: 0.85rem; border-bottom: 1px solid #eee; padding: 5px 0; }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="40" class="me-2">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.1rem;">Control de Capacitaciones</h2>
            </div>
            <div class="d-flex gap-2">
                <a href="nuevo_curso.php" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm">
                    <i class="bi bi-plus-lg"></i> Nuevo Curso
                </a>
                <a href="dashboard.php" class="btn-panel-principal shadow-sm">
                    <i class="bi bi-house-door-fill me-2"></i> Panel Principal
                </a>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="row g-4">
            <?php foreach($cursos as $c): 
                // Obtener inscritos para este curso
                $stmt = $db->prepare("SELECT e.id, e.nombre FROM inscripciones_cursos i JOIN enfermeros e ON i.id_enfermero = e.id WHERE i.id_curso = ?");
                $stmt->execute([$c['id']]);
                $inscritos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div class="col-md-6">
                <div class="card curso-card shadow-sm p-4 h-100">
                    <div class="d-flex justify-content-between">
                        <h5 class="fw-bold texto-profundo"><?php echo $c['titulo']; ?></h5>
                        <span class="badge bg-<?php echo ($c['estatus']=='Finalizado')?'secondary':'success'; ?> rounded-pill h-50">
                            <?php echo $c['estatus']; ?>
                        </span>
                    </div>
                    <p class="small text-muted mb-2"><?php echo $c['descripcion']; ?></p>
                    <div class="row small mb-3 border-bottom pb-2">
                        <div class="col-6"><b>Ponente:</b> <?php echo $c['ponente']; ?></div>
                        <div class="col-6"><b>Créditos:</b> <?php echo $c['creditos']; ?> pts</div>
                    </div>

                    <h6 class="fw-bold small mt-2 text-primary"><i class="bi bi-people-fill me-1"></i> Personal Inscrito (<?php echo count($inscritos); ?>):</h6>
                    <div class="overflow-auto" style="max-height: 150px;">
                        <?php if(count($inscritos) > 0): ?>
                            <?php foreach($inscritos as $ins): ?>
                                <div class="inscrito-item">
                                    <span class="text-primary fw-bold">ID: <?php echo $ins['id']; ?></span> - <?php echo $ins['nombre']; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted small italic">Aún no hay inscritos.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>