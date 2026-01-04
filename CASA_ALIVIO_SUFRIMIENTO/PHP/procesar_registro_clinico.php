<?php
session_start();
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibimos los nuevos campos con el operador ?? por seguridad
    $comorbilidades = $_POST['comorbilidades'] ?? 'Ninguna';
    $estatus = $_POST['estatus_paciente'] ?? 'En Observación';

    $sql = "INSERT INTO hojas_enfermeria (
                id_enfermero, nombre_paciente, num_cama, fecha, turno, 
                presion_arterial, frecuencia_cardiaca, temperatura, 
                saturacion_oxigeno, observaciones, comorbilidades, estatus_paciente
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $db->prepare($sql);
    
    try {
        $stmt->execute([
            $_POST['id_enfermero'], $_POST['nombre_paciente'], $_POST['num_cama'],
            $_POST['fecha'], $_POST['turno'], $_POST['presion_arterial'],
            $_POST['frecuencia_cardiaca'], $_POST['temperatura'],
            $_POST['saturacion_oxigeno'], $_POST['observaciones'],
            $comorbilidades, $estatus
        ]);

        $destino = isset($_SESSION['admin_auth']) ? "dashboard.php" : "panel_personal.php";
        echo "<script>alert('Registro guardado y actualizado en tablero de piso'); window.location.href='$destino';</script>";
    } catch (Exception $e) {
        echo "Error crítico: " . $e->getMessage();
    }
}
?>