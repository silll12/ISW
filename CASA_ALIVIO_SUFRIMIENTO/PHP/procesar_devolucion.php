<?php
session_start();
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "INSERT INTO devoluciones_material (id_enfermero, fecha_hora, origen, producto, cantidad, lote, fecha_caducidad, motivo, comentarios) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    
    try {
        $stmt->execute([
            $_POST['idEnfermero'], $_POST['fechaHora'], $_POST['origenDevolucion'], 
            $_POST['productoID'], $_POST['cantidad'], $_POST['lote'], 
            $_POST['fechaCaducidad'], $_POST['motivoDevolucion'], $_POST['comentarios']
        ]);
        echo "<script>alert('Devolución registrada con éxito'); window.location.href='panel_personal.php';</script>";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}