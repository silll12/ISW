<?php
session_start();
if (!isset($_SESSION['admin_auth'])) { header("Location: ../HTML/index.html"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .tarjeta-accion { transition: all 0.3s ease; border: 1px solid #e0e6ed; cursor: pointer; height: 100%; }
        .tarjeta-accion:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(75, 143, 166, 0.2) !important; background-color: #f8fbff; border-color: var(--azul-medio); }
        .icon-box { width: 60px; height: 60px; background-color: var(--azul-claro); color: var(--azul-profundo); display: flex; align-items: center; justify-content: center; border-radius: 12px; margin: 0 auto 15px; }
    </style>
</head>
<body class="bg-light">

    <header class="bg-white border-bottom shadow-sm py-3 sticky-top">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../IMAGENES/LogoChido.jpg" alt="Logo" width="50" class="me-3">
                <h2 class="fw-bold mb-0 texto-profundo" style="font-size: 1.4rem;">Casa Alivio del Sufrimiento</h2>
            </div>
            <div class="d-flex align-items-center">
                <a href="lista_enfermeros.php" class="btn btn-sm btn-primary me-2 rounded-pill px-3 shadow-sm">
                    <i class="bi bi-people-fill me-1"></i> Ver Personal
                </a>
                <span class="me-3 text-muted d-none d-md-block">Admin: <strong><?php echo $_SESSION['usuario']; ?></strong></span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Cerrar Sesión</a>
            </div>
        </div>
    </header>

    <main class="container mt-5 mb-5">
        <div class="card border-0 shadow-sm p-4 rounded-4 bg-white text-center mb-5">
            <h1 class="texto-profundo fw-bold">Panel Administrativo</h1>
            <p class="text-muted mb-0">Gestión Integral de Enfermería y Servicios Hospitalarios</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4 col-xl-3">
                <a href="registrar_enfermero.php" class="text-decoration-none text-dark">
                    <div class="card tarjeta-accion shadow-sm p-4 text-center rounded-4">
                        <div class="icon-box"><i class="bi bi-person-plus-fill h3 mb-0"></i></div>
                        <h6 class="fw-bold texto-profundo">Registrar Enfermero</h6>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4 col-xl-3">
                <a href="asignar_area.php" class="text-decoration-none text-dark">
                    <div class="card tarjeta-accion shadow-sm p-4 text-center rounded-4">
                        <div class="icon-box"><i class="bi bi-geo-alt-fill h3 mb-0"></i></div>
                        <h6 class="fw-bold texto-profundo">Asignar Área</h6>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4 col-xl-3">
                <a href="asignar_turno.php" class="text-decoration-none text-dark">
                    <div class="card tarjeta-accion shadow-sm p-4 text-center rounded-4">
                        <div class="icon-box"><i class="bi bi-clock-fill h3 mb-0"></i></div>
                        <h6 class="fw-bold texto-profundo">Asignar Turno</h6>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4 col-xl-3">
                <a href="ver_rol.php" class="text-decoration-none text-dark">
                    <div class="card tarjeta-accion shadow-sm p-4 text-center rounded-4">
                        <div class="icon-box"><i class="bi bi-calendar3 h3 mb-0"></i></div>
                        <h6 class="fw-bold texto-profundo">Ver Rol</h6>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4 col-xl-3">
                <a href="crear_rol.php" class="text-decoration-none text-dark">
                    <div class="card tarjeta-accion shadow-sm p-4 text-center rounded-4">
                        <div class="icon-box"><i class="bi bi-calendar-plus-fill h3 mb-0"></i></div>
                        <h6 class="fw-bold texto-profundo">Crear Rol</h6>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4 col-xl-3">
                <a href="ver_hojas.php" class="text-decoration-none text-dark">
                    <div class="card tarjeta-accion shadow-sm p-4 text-center rounded-4">
                        <div class="icon-box"><i class="bi bi-file-earmark-medical-fill h3 mb-0"></i></div>
                        <h6 class="fw-bold texto-profundo">Hoja de Enfermería</h6>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4 col-xl-3">
                <a href="gestion_cursos.php" class="text-decoration-none text-dark">
                    <div class="card tarjeta-accion shadow-sm p-4 text-center rounded-4">
                        <div class="icon-box"><i class="bi bi-book-half h3 mb-0"></i></div>
                        <h6 class="fw-bold texto-profundo">Cursos de Capacitación</h6>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4 col-xl-3">
                <a href="lista_enfermeros.php" class="text-decoration-none text-dark">
                    <div class="card tarjeta-accion shadow-sm p-4 text-center rounded-4">
                        <div class="icon-box"><i class="bi bi-search h3 mb-0"></i></div>
                        <h6 class="fw-bold texto-profundo">Consultar Áreas</h6>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4 col-xl-3">
                <a href="asignacion_automatica.php" class="text-decoration-none text-dark">
                    <div class="card tarjeta-accion shadow-sm p-4 text-center rounded-4 border-primary">
                        <div class="icon-box" style="background-color: #e7f3ff;"><i class="bi bi-cpu-fill h3 mb-0 text-primary"></i></div>
                        <h6 class="fw-bold text-primary">Asignación Automática</h6>
                    </div>
                </a>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>