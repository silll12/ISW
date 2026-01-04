<?php
session_start();
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // En un entorno real aquí iría la lógica de move_uploaded_file()
    // Por ahora guardamos los nombres para simular el proceso
    $asistencia = $_FILES['asistencia']['name'];
    $material = $_FILES['material']['name'];
    $fotos = $_FILES['fotos']['name'];

    $sql = "INSERT INTO charlas_evidencia (titulo, fecha, hora, expositor, lugar, objetivo, ruta_asistencia, ruta_material, ruta_fotos, registrado_por) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $db->prepare($sql);
    
    try {
        $stmt->execute([
            $_POST['titulo'], $_POST['fecha'], $_POST['hora'], 
            $_POST['expositor'], $_POST['lugar'], $_POST['objetivo'],
            $asistencia, $material, $fotos, $_SESSION['usuario']
        ]);
        echo "<script>alert('Evidencia guardada exitosamente'); window.location.href='evidencia_charlas.php';</script>";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}