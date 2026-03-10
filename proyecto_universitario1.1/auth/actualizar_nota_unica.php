<?php
session_start();
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_nota = $_POST['id_nota'];
    $nuevo_puntaje = $_POST['nuevo_puntaje'];
    
    // Datos para la redirección
    $id_alumno = $_POST['id_alumno'];
    $id_materia = $_POST['materia'];
    $lapso = $_POST['lapso'];
    $año = $_POST['año'];

    $query = "UPDATE notas SET puntaje = '$nuevo_puntaje' WHERE id = '$id_nota'";

    if (mysqli_query($conexion, $query)) {
        header("Location: ../ver_notas_alumno.php?id_alumno=$id_alumno&materia=$id_materia&lapso=$lapso&año=$año&status=updated");
    } else {
        echo "Error al actualizar.";
    }
}