<?php
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Manejo de la imagen
    $ruta_foto = "";
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $carpeta = "../IMAGENES/FOTOS_ENFERMEROS/";
        if (!file_exists($carpeta)) mkdir($carpeta, 0777, true);
        
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $ruta_foto = $carpeta . "IMG_" . time() . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_foto);
    }

    // Encriptar contraseña
    $passHash = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO enfermeros (
                nombre, curp, rfc, fecha_nac, genero, nss, identificador, 
                email, estado_civil, direccion, nombre_emergencia, 
                tel_emergencia, foto_ruta, usuario, password
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $db->prepare($sql);
    
    try {
        $stmt->execute([
            $_POST['nombre'], $_POST['curp'], $_POST['rfc'], $_POST['fecha_nac'],
            $_POST['genero'], $_POST['nss'], $_POST['identificador'],
            $_POST['email'], $_POST['estado_civil'], $_POST['direccion'],
            $_POST['nombre_emergencia'], $_POST['tel_emergencia'],
            $ruta_foto, $_POST['usuario'], $passHash
        ]);

        echo "<script>alert('Registro guardado exitosamente'); window.location.href='dashboard.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('Error: El CURP o ID ya existen.'); window.history.back();</script>";
    }
}
?>