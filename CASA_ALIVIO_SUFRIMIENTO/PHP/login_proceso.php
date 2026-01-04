<?php
session_start();
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['usuario'];
    $pass = $_POST['password'];

    // 1. LIMPIAR SESIONES PREVIAS PARA EVITAR CONFLICTOS
    session_unset();

    // 2. BUSCAR PRIMERO EN TABLA DE ADMINISTRADORES
    $stmtAdmin = $db->prepare("SELECT * FROM usuarios WHERE nombre_usuario = ?");
    $stmtAdmin->execute([$user]);
    $admin = $stmtAdmin->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($pass, $admin['password'])) {
        $_SESSION['admin_auth'] = true;
        $_SESSION['usuario'] = $admin['nombre_usuario'];
        header("Location: dashboard.php");
        exit();
    }

    // 3. SI NO ES ADMIN, BUSCAR EN TABLA DE ENFERMEROS
    $stmtEnfe = $db->prepare("SELECT * FROM enfermeros WHERE usuario = ?");
    $stmtEnfe->execute([$user]);
    $enfe = $stmtEnfe->fetch(PDO::FETCH_ASSOC);

    // IMPORTANTE: Verifica que la contraseña coincida con la que el admin registró
    if ($enfe && password_verify($pass, $enfe['password'])) {
        $_SESSION['enfe_auth'] = true;
        $_SESSION['enfe_id'] = $enfe['id'];
        $_SESSION['usuario'] = $enfe['nombre'];
        $_SESSION['foto'] = $enfe['foto_ruta'];
        
        // REDIRECCIÓN AL PANEL DE PERSONAL
        header("Location: panel_personal.php");
        exit();
    } else {
        // Si no entra en ninguno, error
        echo "<script>alert('Usuario o contraseña incorrectos'); window.location.href='../HTML/index.html';</script>";
        exit();
    }
}
?>