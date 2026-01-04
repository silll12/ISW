<?php
try {
    // Conexión a la base de datos SQLite
    $db = new PDO('sqlite:hospital.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. TABLA DE ENFERMEROS (Información general y acceso del personal)
    $db->exec("CREATE TABLE IF NOT EXISTS enfermeros (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nombre TEXT,
        curp TEXT UNIQUE,
        rfc TEXT,
        fecha_nac TEXT,
        genero TEXT,
        nss TEXT,
        identificador TEXT UNIQUE,
        email TEXT,
        estado_civil TEXT,
        direccion TEXT,
        nombre_emergencia TEXT,
        tel_emergencia TEXT,
        foto_ruta TEXT,
        usuario TEXT UNIQUE,
        password TEXT
    )");

    // 2. TABLA DE USUARIOS (Administradores del sistema)
    $db->exec("CREATE TABLE IF NOT EXISTS usuarios (
        id INTEGER PRIMARY KEY AUTOINCREMENT, 
        nombre_usuario TEXT UNIQUE, 
        password TEXT
    )");

    // 3. TABLA DE ASIGNACIONES DE ÁREA
    $db->exec("CREATE TABLE IF NOT EXISTS asignaciones_area (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_enfermero INTEGER,
        area TEXT,
        notas TEXT,
        fecha_asignacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_enfermero) REFERENCES enfermeros(id)
    )");

    // 4. TABLA DE ASIGNACIONES DE TURNO (Horario fijo inicial)
    $db->exec("CREATE TABLE IF NOT EXISTS asignaciones_turno (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_enfermero INTEGER,
        turno TEXT,
        dias_laborales TEXT,
        fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_enfermero) REFERENCES enfermeros(id)
    )");

    // 5. TABLA DE ROLES MENSUALES (Calendario día por día)
    $db->exec("CREATE TABLE IF NOT EXISTS roles_mensuales (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_enfermero INTEGER,
        dia INTEGER,
        mes INTEGER,
        anio INTEGER,
        turno TEXT,
        FOREIGN KEY (id_enfermero) REFERENCES enfermeros(id)
    )");

    // 6. TABLA DE HOJAS DE ENFERMERÍA (Registros clínicos y Reporte de Piso)
    $db->exec("CREATE TABLE IF NOT EXISTS hojas_enfermeria (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_enfermero INTEGER,
        nombre_paciente TEXT,
        num_cama TEXT,
        fecha TEXT,
        turno TEXT,
        presion_arterial TEXT,
        frecuencia_cardiaca TEXT,
        temperatura TEXT,
        saturacion_oxigeno TEXT,
        observaciones TEXT,
        comorbilidades TEXT,
        estatus_paciente TEXT DEFAULT 'En Observación',
        fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_enfermero) REFERENCES enfermeros(id)
    )");

    // 7. TABLA DE CURSOS DE CAPACITACIÓN (Catálogo administrativo)
    $db->exec("CREATE TABLE IF NOT EXISTS cursos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        titulo TEXT,
        descripcion TEXT,
        ponente TEXT,
        fecha_inicio DATE,
        fecha_termino DATE,
        cupo_maximo INTEGER,
        creditos INTEGER,
        temario_ruta TEXT,
        estatus TEXT DEFAULT 'Próximo'
    )");

    // 8. TABLA DE INSCRIPCIONES Y CALIFICACIONES (Cursos)
    $db->exec("CREATE TABLE IF NOT EXISTS inscripciones_cursos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_curso INTEGER,
        id_enfermero INTEGER,
        asistencia_porcentaje INTEGER DEFAULT 0,
        calificacion TEXT DEFAULT 'Pendiente',
        fecha_inscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_curso) REFERENCES cursos(id),
        FOREIGN KEY (id_enfermero) REFERENCES enfermeros(id)
    )");

    // 9. TABLA DE CRITERIOS DE ASIGNACIÓN AUTOMÁTICA
    $db->exec("CREATE TABLE IF NOT EXISTS criterios_asignacion (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        area TEXT UNIQUE,
        ratio_paciente_enfermero INTEGER,
        nivel_criticidad TEXT,
        especialidad_requerida TEXT
    )");

    // 10. TABLA DE PROPUESTAS DE ASIGNACIÓN AUTOMÁTICA
    $db->exec("CREATE TABLE IF NOT EXISTS propuestas_asignacion (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_enfermero INTEGER,
        area TEXT,
        turno TEXT,
        fecha DATE,
        justificacion TEXT,
        estado TEXT DEFAULT 'Pendiente', 
        FOREIGN KEY (id_enfermero) REFERENCES enfermeros(id)
    )");

    // 11. TABLA DE DEVOLUCIÓN DE MATERIAL E INSUMOS
    $db->exec("CREATE TABLE IF NOT EXISTS devoluciones_material (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_enfermero INTEGER,
        fecha_hora TEXT,
        origen TEXT,
        producto TEXT,
        cantidad INTEGER,
        lote TEXT,
        fecha_caducidad TEXT,
        motivo TEXT,
        comentarios TEXT,
        FOREIGN KEY (id_enfermero) REFERENCES enfermeros(id)
    )");

    // 12. TABLA PARA CHARLAS INFORMATIVAS Y EVIDENCIAS
    $db->exec("CREATE TABLE IF NOT EXISTS charlas_evidencia (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        titulo TEXT,
        fecha DATE,
        hora TEXT,
        expositor TEXT,
        lugar TEXT,
        objetivo TEXT,
        ruta_asistencia TEXT,
        ruta_material TEXT,
        ruta_fotos TEXT,
        registrado_por TEXT,
        fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 13. TABLA PARA REGISTRO DE INCIDENTES (Seguridad del Paciente)
    $db->exec("CREATE TABLE IF NOT EXISTS incidentes_reportes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_enfermero INTEGER,
        titulo TEXT,
        fecha_hora TEXT,
        tipo TEXT,
        lugar TEXT,
        descripcion TEXT,
        evidencia_rutas TEXT,
        estado TEXT DEFAULT 'Pendiente',
        acciones_tomadas TEXT,
        fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_enfermero) REFERENCES enfermeros(id)
    )");

    // 14. TABLA PARA GESTIÓN DE INVENTARIO POR PISO
    $db->exec("CREATE TABLE IF NOT EXISTS inventario_piso (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        tipo_movimiento TEXT,
        nombre_insumo TEXT,
        cantidad INTEGER,
        lote TEXT,
        fecha_caducidad DATE,
        unidad_medida TEXT,
        destino TEXT,
        id_enfermero INTEGER,
        stock_minimo INTEGER,
        fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_enfermero) REFERENCES enfermeros(id)
    )");

    // --- USUARIO ADMIN POR DEFECTO ---
    $check = $db->query("SELECT COUNT(*) FROM usuarios WHERE nombre_usuario = 'admin'");
    if ($check->fetchColumn() == 0) {
        $passHash = password_hash('1234', PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO usuarios (nombre_usuario, password) VALUES (?, ?)");
        $stmt->execute(['admin', $passHash]);
    }

} catch (PDOException $e) {
    die("Error de conexión con la base de datos: " . $e->getMessage());
}
?>