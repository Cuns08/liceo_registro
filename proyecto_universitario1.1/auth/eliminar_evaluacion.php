<?php
session_start();
require_once('../config/db.php');

if (isset($_GET['materia']) && isset($_GET['titulo'])) {
    $id_materia = mysqli_real_escape_string($conexion, $_GET['materia']);
    $titulo = mysqli_real_escape_string($conexion, $_GET['titulo']);
    $año = $_GET['año'];
    $lapso = $_GET['lapso'];

    // BORRA SOLO LAS NOTAS, NO AL ALUMNO
    $query = "DELETE FROM notas WHERE id_materia = '$id_materia' AND titulo_evaluacion = '$titulo' AND lapso = '$lapso'";

    if (mysqli_query($conexion, $query)) {
        header("Location: ../ver_seccion.php?materia=$id_materia&año=$año&lapso=$lapso&status=deleted");
    } else {
        echo "Error al eliminar: " . mysqli_error($conexion);
    }
}
?>