<?php
session_start();
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_materia = $_POST['id_materia'];
    $fecha = $_POST['fecha'];
    $año = $_POST['año'];
    $accion = $_POST['accion'];

    if ($accion == 'eliminar') {
        // ELIMINAR
        $sql = "DELETE FROM asistencia WHERE id_materia = '$id_materia' AND fecha = '$fecha'";
        mysqli_query($conexion, $sql);
    } else {
        // AGREGAR O MODIFICAR (INSERT ... ON DUPLICATE KEY UPDATE)
        foreach ($_POST['asistencia'] as $id_alumno => $estado) {
            $sql = "INSERT INTO asistencia (id_alumno, id_materia, fecha, estado) 
                    VALUES ('$id_alumno', '$id_materia', '$fecha', '$estado')
                    ON DUPLICATE KEY UPDATE estado = '$estado'";
            mysqli_query($conexion, $sql);
        }
    }

    header("Location: ../ver_seccion.php?materia=$id_materia&año=$año&msg=ok");
}