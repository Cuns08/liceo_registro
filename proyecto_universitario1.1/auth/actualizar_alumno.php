<?php
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // IDs de referencia
    $id_alu = mysqli_real_escape_string($conexion, $_POST['id_alumno']);
    $id_rep = mysqli_real_escape_string($conexion, $_POST['id_rep']);

    // --- DATOS DEL ALUMNO ---
    $cedula    = mysqli_real_escape_string($conexion, $_POST['cedula']); // Nueva variable capturada
    $nombres   = mysqli_real_escape_string($conexion, $_POST['nombres']);
    $apellidos = mysqli_real_escape_string($conexion, $_POST['apellidos']);
    $año       = mysqli_real_escape_string($conexion, $_POST['año']);

    // --- DATOS DEL REPRESENTANTE ---
    $r_nom     = mysqli_real_escape_string($conexion, $_POST['rep_nombres']);
    $r_tel     = mysqli_real_escape_string($conexion, $_POST['rep_telefono']);
    $r_dir     = mysqli_real_escape_string($conexion, $_POST['rep_direccion']);

    // 1. Actualizamos la tabla alumnos (Ahora incluye la cédula)
    $up_alu = "UPDATE alumnos SET 
                cedula = '$cedula', 
                nombres = '$nombres', 
                apellidos = '$apellidos', 
                año = '$año' 
               WHERE id = '$id_alu'";
    
    $query_alu = mysqli_query($conexion, $up_alu);

    // 2. Actualizamos la tabla representantes
    $up_rep = "UPDATE representantes SET 
                nombres_rep = '$r_nom', 
                telefono_rep = '$r_tel', 
                direccion_rep = '$r_dir' 
               WHERE id = '$id_rep'";
    
    $query_rep = mysqli_query($conexion, $up_rep);

    // Verificación básica de éxito
    if($query_alu && $query_rep) {
        header("Location: ../alumnos.php?status=updated");
    } else {
        // En caso de error, puedes redirigir con un mensaje de error
        header("Location: ../alumnos.php?status=error");
    }
    exit();
}