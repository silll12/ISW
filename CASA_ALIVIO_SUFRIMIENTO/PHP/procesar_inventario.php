<?php
session_start();
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "INSERT INTO inventario_piso (
                tipo_movimiento, nombre_insumo, cantidad, lote, 
                fecha_caducidad, unidad_medida, destino, id_enfermero, stock_minimo
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $db->prepare($sql);
    
    try {
        $stmt->execute([
            $_POST['tipo_movimiento'], $_POST['nombre_insumo'], $_POST['cantidad'],
            $_POST['lote'], $_POST['fecha_caducidad'], $_POST['unidad_medida'],
            $_POST['destino'], $_SESSION['enfe_id'], $_POST['stock_minimo']
        ]);
        echo "<script>alert('Movimiento de inventario registrado con éxito'); window.location.href='panel_personal.php';</script>";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}