<?php
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombres      = mysqli_real_escape_string($conexion, $_POST['nombres']);
    $apellidos    = mysqli_real_escape_string($conexion, $_POST['apellidos']);
    $cedula       = mysqli_real_escape_string($conexion, $_POST['cedula']);
    $especialidad = mysqli_real_escape_string($conexion, $_POST['especialidad']);
    $telefono     = mysqli_real_escape_string($conexion, $_POST['telefono']);

    // --- EVITAR DUPLICADOS ---
    mysqli_query($conexion, "DELETE FROM usuarios WHERE cedula = '$cedula'");

    // 1. CREAR USUARIO (Password por defecto es su cédula)
    $sql_user = "INSERT INTO usuarios (cedula, password, rol_id) VALUES ('$cedula', '$cedula', 2)";
    
    if (mysqli_query($conexion, $sql_user)) {
        $user_id = mysqli_insert_id($conexion);

        // 2. CREAR PERFIL DE PROFESOR
        $sql_prof = "INSERT INTO profesores (nombres, apellidos, cedula, especialidad, telefono, usuario_id) 
                     VALUES ('$nombres', '$apellidos', '$cedula', '$especialidad', '$telefono', '$user_id')";
        
        if (mysqli_query($conexion, $sql_prof)) {
            header("Location: ../registrar_profesor.php?status=success");
            exit();
        } else {
            die("Error en Profesores: " . mysqli_error($conexion));
        }
    } else {
        die("Error en Usuarios: " . mysqli_error($conexion));
    }
}