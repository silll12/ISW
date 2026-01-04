<?php
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "INSERT INTO hojas_enfermeria (
                id_enfermero, nombre_paciente, num_cama, fecha, turno, 
                presion_arterial, frecuencia_cardiaca, temperatura, 
                saturacion_oxigeno, observaciones
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $db->prepare($sql);
    
    try {
        $stmt->execute([
            $_POST['id_enfermero'], $_POST['nombre_paciente'], $_POST['num_cama'],
            $_POST['fecha'], $_POST['turno'], $_POST['presion_arterial'],
            $_POST['frecuencia_cardiaca'], $_POST['temperatura'],
            $_POST['saturacion_oxigeno'], $_POST['observaciones']
        ]);

        echo "<script>alert('Hoja registrada correctamente'); window.location.href='dashboard.php';</script>";
    } catch (Exception $e) {
        echo "Error al guardar: " . $e->getMessage();
    }
}
?>