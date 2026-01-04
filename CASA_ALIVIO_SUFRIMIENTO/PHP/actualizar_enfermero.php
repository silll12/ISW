<?php
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $stmt_old = $db->prepare("SELECT foto_ruta FROM enfermeros WHERE id = ?");
    $stmt_old->execute([$id]);
    $old_foto = $stmt_old->fetchColumn();

    $ruta_foto = $old_foto;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $ruta_foto = "../IMAGENES/FOTOS_ENFERMEROS/" . time() . "_" . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_foto);
    }

    $sql = "UPDATE enfermeros SET nombre=?, curp=?, rfc=?, foto_ruta=? WHERE id=?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$_POST['nombre'], $_POST['curp'], $_POST['rfc'], $ruta_foto, $id]);

    echo "<script>alert('Cambios guardados'); window.location.href='lista_enfermeros.php';</script>";
}
?>