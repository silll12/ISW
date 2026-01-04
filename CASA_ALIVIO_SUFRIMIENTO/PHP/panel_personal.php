<?php
session_start();
if (!isset($_SESSION['enfe_auth']) || $_SESSION['enfe_auth'] !== true) {
    header("Location: ../HTML/index.html");
    exit();
}
$nombreEnfermero = $_SESSION['usuario'];
$idEnfermero = $_SESSION['enfe_id'];
$fotoPerfil = !empty($_SESSION['foto']) ? $_SESSION['foto'] : '../IMAGENES/default-user.png';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Personal | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        :root { --azul-oscuro: #15324d; }
        .tarjeta-personal { transition: all 0.3s ease; border: 1px solid #e0e6ed; height: 100%; cursor: pointer; border-radius: 20px !important; background: white; }
        .tarjeta-personal:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; background-color: #f0f7ff; border-color: #0d6efd; }
        .icon-circle { width: 60px; height: 60px; background-color: #e7f3ff; color: #0d6efd; display: flex; align-items: center; justify-content: center; border-radius: 15px; margin: 0 auto 15px; }
        .user-photo { width: 45px; height: 45px; object-fit: cover; border-radius: 50%; border: 2px solid #0d6efd; }
        .btn-salir { border-radius: 50px; padding: 5px 20px; }
        a { text-decoration: none; color: inherit; }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-2 sticky-top">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="45" class="me-3">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.2rem;">Casa Alivio - Portal Personal</h2>
            </div>
            <div class="d-flex align-items-center">
                <div class="text-end me-3 d-none d-md-block">
                    <small class="text-muted d-block lh-1">Enfermería</small>
                    <span class="fw-bold"><?php echo $nombreEnfermero; ?></span>
                </div>
                <img src="<?php echo $fotoPerfil; ?>" class="user-photo me-3 shadow-sm" onerror="this.src='../IMAGENES/default-user.png'">
                <a href="logout.php" class="btn btn-outline-danger btn-sm btn-salir">Salir</a>
            </div>
        </div>
    </header>

    <main class="container mt-5 mb-5">
        <div class="text-center mb-5">
            <h2 class="texto-profundo fw-bold">Bienvenido al Sistema</h2>
            <p class="text-muted">Gestione sus actividades diarias y registros clínicos</p>
        </div>

        <div class="row g-4 justify-content-center">
            
            <div class="col-6 col-md-4 col-lg-3">
                <a href="personal_ver_rol.php">
                    <div class="card tarjeta-personal shadow-sm p-4 text-center">
                        <div class="icon-circle"><i class="bi bi-calendar3 h3 mb-0"></i></div>
                        <h6 class="fw-bold">Ver mi Rol</h6>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <a href="pacientes_historial.php">
                    <div class="card tarjeta-personal shadow-sm p-4 text-center">
                        <div class="icon-circle"><i class="bi bi-file-earmark-medical h3 mb-0"></i></div>
                        <h6 class="fw-bold">Hoja de Enfermería</h6>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <a href="pacientes_por_area.php">
                    <div class="card tarjeta-personal shadow-sm p-4 text-center">
                        <div class="icon-circle"><i class="bi bi-people h3 mb-0"></i></div>
                        <h6 class="fw-bold">Pacientes por Área</h6>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <a href="personal_cursos.php">
                    <div class="card tarjeta-personal shadow-sm p-4 text-center">
                        <div class="icon-circle"><i class="bi bi-journal-check h3 mb-0"></i></div>
                        <h6 class="fw-bold">Inscripción Cursos</h6>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <a href="devolver_material.php">
                    <div class="card tarjeta-personal shadow-sm p-4 text-center">
                        <div class="icon-circle"><i class="bi bi-box-arrow-left h3 mb-0"></i></div>
                        <h6 class="fw-bold">Devolver Material</h6>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <a href="evidencia_charlas.php">
                    <div class="card tarjeta-personal shadow-sm p-4 text-center">
                        <div class="icon-circle"><i class="bi bi-camera h3 mb-0"></i></div>
                        <h6 class="fw-bold">Evidencia Charlas</h6>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <a href="registrar_incidente.php">
                    <div class="card tarjeta-personal shadow-sm p-4 text-center">
                        <div class="icon-circle"><i class="bi bi-exclamation-triangle h3 mb-0"></i></div>
                        <h6 class="fw-bold">Registrar Incidente</h6>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <a href="reporte_piso.php">
                    <div class="card tarjeta-personal shadow-sm p-4 text-center">
                        <div class="icon-circle"><i class="bi bi-file-text h3 mb-0"></i></div>
                        <h6 class="fw-bold">Reporte Diario</h6>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <a href="reporte_piso.php">
                    <div class="card tarjeta-personal shadow-sm p-4 text-center">
                        <div class="icon-circle"><i class="bi bi-bar-chart-steps h3 mb-0"></i></div>
                        <h6 class="fw-bold">Pacientes por Piso</h6>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <a href="consultar_mi_area.php">
                    <div class="card tarjeta-personal shadow-sm p-4 text-center">
                        <div class="icon-circle"><i class="bi bi-geo-alt h3 mb-0"></i></div>
                        <h6 class="fw-bold">Consultar mi Área</h6>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-4 col-lg-3 mx-auto">
                <a href="gestion_inventario.php">
                    <div class="card tarjeta-personal shadow-sm p-4 border-primary text-center">
                        <div class="icon-circle" style="background-color: #e7f3ff;"><i class="bi bi-archive h3 mb-0 text-primary"></i></div>
                        <h6 class="fw-bold text-primary">Gestión Inventario</h6>
                    </div>
                </a>
            </div>
        </div>
    </main>

    <footer class="text-center mt-5 mb-4 text-muted small">
        &copy; 2026 Casa Alivio del Sufrimiento - Portal del Trabajador
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>