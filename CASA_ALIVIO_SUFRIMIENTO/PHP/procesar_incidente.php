<?php
session_start();
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idEnfe = $_SESSION['enfe_id'];
    $titulo = $_POST['titulo'];
    $fecha_hora = $_POST['fecha_hora'];
    $tipo = $_POST['tipo'];
    $lugar = $_POST['lugar'];
    $desc = $_POST['description'];
    $estado = $_POST['estado'];
    $acciones = $_POST['acciones'];

    // Simulación de nombres de archivos subidos
    $evidencias = !empty($_FILES['evidencia']['name'][0]) ? implode(", ", $_FILES['evidencia']['name']) : 'Sin archivos';

    $sql = "INSERT INTO incidentes_reportes (id_enfermero, titulo, fecha_hora, tipo, lugar, descripcion, evidencia_rutas, estado, acciones_tomadas) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $db->prepare($sql);
    
    try {
        $stmt->execute([$idEnfe, $titulo, $fecha_hora, $tipo, $lugar, $desc, $evidencias, $estado, $acciones]);
        echo "<script>alert('Reporte de incidente registrado correctamente. Se ha notificado a supervisión.'); window.location.href='panel_personal.php';</script>";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}