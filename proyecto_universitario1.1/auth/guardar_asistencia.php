<?php
session_start();
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_materia = $_POST['id_materia'];
    $fecha = $_POST['fecha'];
    $año = $_POST['año'];
    $asistencias = $_POST['asistencia']; // Array [id_alumno => 'Presente'/'Ausente']

    foreach ($asistencias as $id_alumno => $estado) {
        $id_alumno = mysqli_real_escape_string($conexion, $id_alumno);
        $estado = mysqli_real_escape_string($conexion, $estado);
        
        // Usamos INSERT ... ON DUPLICATE KEY UPDATE por si el profesor quiere corregir la lista del mismo día
        $sql = "INSERT INTO asistencia (id_alumno, id_materia, fecha, estado) 
                VALUES ('$id_alumno', '$id_materia', '$fecha', '$estado')
                ON DUPLICATE KEY UPDATE estado = '$estado'";
        mysqli_query($conexion, $sql);
    }

    header("Location: ../ver_seccion.php?materia=$id_materia&año=$año&status=asistencia_ok");
}