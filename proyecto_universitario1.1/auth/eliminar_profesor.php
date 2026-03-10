<?php
require_once('../config/db.php');

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conexion, $_GET['id']);

    // 1. Buscamos el usuario_id antes de borrar al profe
    $query = mysqli_query($conexion, "SELECT usuario_id FROM profesores WHERE id = '$id'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $user_id = $data['usuario_id'];

        // 2. Borramos al profesor
        mysqli_query($conexion, "DELETE FROM profesores WHERE id = '$id'");

        // 3. Borramos su cuenta de usuario (Libera la cédula)
        if ($user_id) {
            mysqli_query($conexion, "DELETE FROM usuarios WHERE id = '$user_id'");
        }
    }

    header("Location: ../profesores.php?status=deleted");
    exit();
}