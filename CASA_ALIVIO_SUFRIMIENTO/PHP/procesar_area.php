<?php
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Crear tabla de asignaciones si no existe
    $db->exec("CREATE TABLE IF NOT EXISTS asignaciones_area (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_enfermero INTEGER,
        area TEXT,
        notas TEXT,
        fecha_asignacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_enfermero) REFERENCES enfermeros(id)
    )");

    $stmt = $db->prepare("INSERT INTO asignaciones_area (id_enfermero, area, notas) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['id_enfermero'], $_POST['area'], $_POST['notas']]);

    echo "<script>alert('Área asignada correctamente'); window.location.href='dashboard.php';</script>";
}
?>