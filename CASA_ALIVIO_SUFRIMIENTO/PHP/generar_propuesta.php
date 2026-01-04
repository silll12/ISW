<?php
session_start();
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ratio = $_POST['ratio'];
    $area = $_POST['area_critica'];
    $turno = $_POST['turno'];

    // Obtener enfermeros disponibles
    $enfermeros = $db->query("SELECT id, nombre FROM enfermeros")->fetchAll(PDO::FETCH_ASSOC);
    
    $db->beginTransaction();
    try {
        // Limpiar propuestas anteriores que no fueron aprobadas
        $db->exec("DELETE FROM propuestas_asignacion WHERE estado = 'Pendiente'");

        foreach($enfermeros as $enf) {
            $stmt = $db->prepare("INSERT INTO propuestas_asignacion (id_enfermero, area, turno, fecha, justificacion) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $enf['id'], 
                $area, 
                $turno, 
                date('Y-m-d'), 
                "Asignado automáticamente para equilibrar la carga de trabajo en el área de $area."
            ]);
        }
        $db->commit();
        header("Location: revisar_propuesta.php");
    } catch (Exception $e) {
        $db->rollBack();
        echo "Error al generar la propuesta: " . $e->getMessage();
    }
}
?>