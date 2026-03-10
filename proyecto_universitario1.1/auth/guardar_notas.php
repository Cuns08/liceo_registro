<?php
session_start();
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_materia = $_POST['id_materia'];
    $año = $_POST['año'];
    $lapso = $_POST['lapso'];
    $titulo = mysqli_real_escape_string($conexion, $_POST['titulo']);
    $notas = $_POST['notas'];

    foreach ($notas as $id_alumno => $puntaje) {
        $p = mysqli_real_escape_string($conexion, $puntaje);
        $a = mysqli_real_escape_string($conexion, $id_alumno);
        
        mysqli_query($conexion, "INSERT INTO notas (id_alumno, id_materia, lapso, titulo_evaluacion, puntaje) 
                                 VALUES ('$a', '$id_materia', '$lapso', '$titulo', '$p')");
    }

    header("Location: ../ver_seccion.php?materia=$id_materia&año=$año&lapso=$lapso&status=ok");
}