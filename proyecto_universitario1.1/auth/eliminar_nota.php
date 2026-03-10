<?php
session_start();
require_once('../config/db.php'); // Sube un nivel para buscar la config

if (isset($_GET['id']) && isset($_GET['alu'])) {
    $id_nota = mysqli_real_escape_string($conexion, $_GET['id']);
    $id_alumno = mysqli_real_escape_string($conexion, $_GET['alu']);

    $query = "DELETE FROM notas WHERE id = '$id_nota'";
    
    if (mysqli_query($conexion, $query)) {
        // Redirige de vuelta al expediente con un mensaje de éxito
        header("Location: ../perfil_estudiante_completo.php?id=$id_alumno&status=deleted");
        exit();
    } else {
        echo "Error al eliminar: " . mysqli_error($conexion);
    }
} else {
    echo "Faltan datos para eliminar.";
}
?>