<?php
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Crear tabla si no existe (por seguridad)
    $db->exec("CREATE TABLE IF NOT EXISTS asignaciones_turno (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_enfermero INTEGER,
        turno TEXT,
        dias_laborales TEXT,
        fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_enfermero) REFERENCES enfermeros(id)
    )");

    $stmt = $db->prepare("INSERT INTO asignaciones_turno (id_enfermero, turno, dias_laborales) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['id_enfermero'], $_POST['turno'], $_POST['dias']]);

    echo "<script>alert('Turno asignado con éxito'); window.location.href='dashboard.php';</script>";
}
?>