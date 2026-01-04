<?php
session_start();
if (!isset($_SESSION['admin_auth'])) { header("Location: ../HTML/index.html"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Enfermería | Casa Alivio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/estilos.css">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <link rel="icon" href="../IMAGENES/LogoChido.png">
    <style>
        .foto-preview { width: 150px; height: 150px; object-fit: cover; border-radius: 50%; border: 3px solid var(--azul-medio); cursor: pointer; }
        .section-title { border-left: 5px solid var(--azul-medio); padding-left: 10px; margin-top: 30px; color: var(--azul-profundo); }
        .form-label { font-weight: 600; color: #555; }
    </style>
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

    <main class="container mb-5">
        <div class="card border-0 shadow rounded-4 p-4 p-md-5 bg-white">
            <div class="text-center mb-4">
                <h2 class="fw-bold texto-profundo">Registrar Nuevo Enfermero/a</h2>
                <p class="text-muted">Módulo de Recursos Humanos</p>
            </div>

            <form action="procesar_registro.php" method="POST" enctype="multipart/form-data">
                
                <div class="text-center mb-4">
                    <img id="imgPreview" src="https://via.placeholder.com/150" class="foto-preview mb-2" onclick="document.getElementById('foto').click()">
                    <input type="file" name="foto" id="foto" hidden accept="image/*" onchange="previewImage(event)">
                    <p class="small text-muted">Click en la imagen para subir foto de perfil</p>
                </div>

                <h5 class="section-title fw-bold">Información Personal</h5>
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Nombre Completo</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Nombres y Apellidos" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">CURP</label>
                        <input type="text" name="curp" class="form-control" maxlength="18" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">RFC</label>
                        <input type="text" name="rfc" class="form-control" maxlength="13" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nac" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Género</label>
                        <select name="genero" class="form-select" required>
                            <option value="">Seleccione...</option>
                            <option value="Femenino">Femenino</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Estado Civil</label>
                        <select name="estado_civil" class="form-select">
                            <option value="Soltero/a">Soltero/a</option>
                            <option value="Casado/a">Casado/a</option>
                            <option value="Divorciado/a">Divorciado/a</option>
                        </select>
                    </div>
                </div>

                <h5 class="section-title fw-bold">Seguridad Social y Contacto</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">NSS (Número de Seguro Social)</label>
                        <input type="text" name="nss" class="form-control" placeholder="11 dígitos" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Correo Electrónico</label>
                        <input type="email" name="email" class="form-control" placeholder="ejemplo@hospital.com" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Dirección Completa</label>
                        <input type="text" name="direccion" class="form-control" placeholder="Calle, Número, Colonia y CP" required>
                    </div>
                </div>

                <h5 class="section-title fw-bold">Contacto de Emergencia</h5>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Nombre Completo del Contacto</label>
                        <input type="text" name="nombre_emergencia" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Teléfono de Emergencia</label>
                        <input type="tel" name="tel_emergencia" class="form-control" required>
                    </div>
                </div>

                <h5 class="section-title fw-bold">Seguridad y Acceso al Sistema</h5>
                <div class="row g-3 bg-light p-3 rounded-3 border">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nombre de Usuario</label>
                        <input type="text" name="usuario" class="form-control border-primary" placeholder="Ej: enfermero01" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Contraseña</label>
                        <input type="password" name="password" class="form-control border-primary" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Identificador Único (ID)</label>
                        <input type="text" name="identificador" class="form-control" placeholder="ID de empleado" required>
                    </div>
                </div>

                <div class="mt-5 d-flex gap-3">
                    <button type="submit" class="btn btn-azul-redondeado px-5 py-2 fw-bold shadow-sm">GUARDAR REGISTRO</button>
                    <button type="reset" class="btn btn-outline-secondary px-5 py-2">LIMPIAR</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function(){
                var output = document.getElementById('imgPreview');
                output.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>
</html>