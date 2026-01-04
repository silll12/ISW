<?php
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mes = $_POST['mes'];
    $anio = $_POST['anio'];

    // Crear tabla de roles si no existe
    $db->exec("CREATE TABLE IF NOT EXISTS roles_mensuales (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        id_enfermero INTEGER,
        dia INTEGER,
        mes INTEGER,
        anio INTEGER,
        turno TEXT,
        FOREIGN KEY (id_enfermero) REFERENCES enfermeros(id)
    )");

    $db->beginTransaction();
    try {
        foreach ($_POST['rol'] as $id_enfe => $dias) {
            foreach ($dias as $dia => $turno) {
                // Insertar o reemplazar asignación
                $stmt = $db->prepare("INSERT INTO roles_mensuales (id_enfermero, dia, mes, anio, turno) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$id_enfe, $dia, $mes, $anio, $turno]);
            }
        }
        $db->commit();
        echo "<script>alert('Rol mensual creado con éxito'); window.location.href='dashboard.php';</script>";
    } catch (Exception $e) {
        $db->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>