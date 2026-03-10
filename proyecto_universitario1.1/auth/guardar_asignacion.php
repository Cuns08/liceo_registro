<?php
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_materia  = mysqli_real_escape_string($conexion, $_POST['id_materia']);
    $id_profesor = mysqli_real_escape_string($conexion, $_POST['id_profesor']);

    // Si elegimos quitar al profesor, ponemos NULL en la base de datos
    if ($id_profesor == "NULL") {
        $sql = "UPDATE materias SET id_profesor = NULL WHERE id = '$id_materia'";
    } else {
        $sql = "UPDATE materias SET id_profesor = '$id_profesor' WHERE id = '$id_materia'";
    }

    if (mysqli_query($conexion, $sql)) {
        // Redirigir con mensaje de éxito
        header("Location: ../materias.php?status=ok");
        exit();
    } else {
        echo "Error actualizando: " . mysqli_error($conexion);
    }
}