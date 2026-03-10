<?php
session_start();
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Recoger metadatos
    $id_materia = mysqli_real_escape_string($conexion, $_POST['materia']);
    $año = mysqli_real_escape_string($conexion, $_POST['año']);
    $lapso = mysqli_real_escape_string($conexion, $_POST['lapso']);
    $titulo_original = mysqli_real_escape_string($conexion, $_POST['titulo_original']);
    $nuevo_titulo = mysqli_real_escape_string($conexion, $_POST['nuevo_titulo']);

    // 2. Si el usuario pulsó "Eliminar Evaluación" (botón que añadiremos abajo)
    if (isset($_POST['eliminar_evaluacion'])) {
        $sql_del = "DELETE FROM notas 
                    WHERE id_materia = '$id_materia' 
                    AND titulo_evaluacion = '$titulo_original' 
                    AND lapso = '$lapso'";
        
        if (mysqli_query($conexion, $sql_del)) {
            header("Location: ../ver_seccion.php?materia=$id_materia&año=$año&lapso=$lapso&status=deleted");
            exit();
        }
    }

    // 3. Actualizar Notas Individuales
    $notas_editadas = $_POST['notas']; // Array [id_nota => puntaje]
    foreach ($notas_editadas as $id_nota => $puntaje) {
        $id_n = mysqli_real_escape_string($conexion, $id_nota);
        $pts = mysqli_real_escape_string($conexion, $puntaje);
        
        // Actualizamos puntaje y también el título (por si cambió)
        $sql_up = "UPDATE notas SET 
                   puntaje = '$pts', 
                   titulo_evaluacion = '$nuevo_titulo' 
                   WHERE id = '$id_n'";
        mysqli_query($conexion, $sql_up);
    }

    // Redirección con éxito
    header("Location: ../ver_seccion.php?materia=$id_materia&año=$año&lapso=$lapso&status=updated");
    exit();
}