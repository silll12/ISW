<?php
session_start();
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $db->beginTransaction();
    try {
        foreach ($_POST['cambio'] as $id_propuesta => $accion) {
            if ($accion == 'OK') {
                // 1. Obtener los datos de la propuesta
                $stmt = $db->prepare("SELECT * FROM propuestas_asignacion WHERE id = ?");
                $stmt->execute([$id_propuesta]);
                $p = $stmt->fetch(PDO::FETCH_ASSOC);

                // 2. Insertar en la tabla oficial de asignaciones de área
                $ins = $db->prepare("INSERT INTO asignaciones_area (id_enfermero, area, notas) VALUES (?, ?, ?)");
                $ins->execute([$p['id_enfermero'], $p['area'], 'Asignado mediante proceso automático']);

                // 3. Marcar propuesta como aprobada
                $upd = $db->prepare("UPDATE propuestas_asignacion SET estado = 'Aprobada' WHERE id = ?");
                $upd->execute([$id_propuesta]);
            } else {
                // Si se rechaza, solo actualizamos el estado
                $upd = $db->prepare("UPDATE propuestas_asignacion SET estado = 'Rechazada' WHERE id = ?");
                $upd->execute([$id_propuesta]);
            }
        }
        $db->commit();
        echo "<script>alert('Asignaciones aplicadas correctamente'); window.location.href='dashboard.php';</script>";
    } catch (Exception $e) {
        $db->rollBack();
        echo "Error al confirmar: " . $e->getMessage();
    }
}
?>