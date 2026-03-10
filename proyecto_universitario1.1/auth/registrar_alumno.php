<?php
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Datos del Alumno
    $nombres   = mysqli_real_escape_string($conexion, $_POST['alu_nombres']);
    $apellidos = mysqli_real_escape_string($conexion, $_POST['alu_apellidos']);
    $cedula    = mysqli_real_escape_string($conexion, $_POST['alu_cedula']);
    $año       = mysqli_real_escape_string($conexion, $_POST['alu_año']);
    $sexo      = mysqli_real_escape_string($conexion, $_POST['alu_sexo']);

    // Datos del Representante
    $nombres_rep   = mysqli_real_escape_string($conexion, $_POST['rep_nombres']);
    $cedula_rep    = mysqli_real_escape_string($conexion, $_POST['rep_cedula']);
    $telefono_rep  = mysqli_real_escape_string($conexion, $_POST['rep_telefono']);
    $direccion_rep = mysqli_real_escape_string($conexion, $_POST['rep_direccion']);

    // --- LIMPIEZA PREVENTIVA ---
    // Si la cédula ya existe en usuarios, la borramos para re-intentar el registro limpio
    mysqli_query($conexion, "DELETE FROM usuarios WHERE cedula = '$cedula'");
    // Borramos también si existe el representante con esa cédula para evitar duplicados
    mysqli_query($conexion, "DELETE FROM representantes WHERE cedula_rep = '$cedula_rep'");

    // 1. Crear Usuario (Rol 3 = Alumno)
    $sql_user = "INSERT INTO usuarios (cedula, password, rol_id) VALUES ('$cedula', '$cedula', 3)";
    if (!mysqli_query($conexion, $sql_user)) {
        die("Error creando usuario: " . mysqli_error($conexion));
    }
    $usuario_id = mysqli_insert_id($conexion);

    // 2. Crear Representante
    $sql_rep = "INSERT INTO representantes (nombres_rep, apellidos_rep, cedula_rep, telefono_rep, direccion_rep) 
                VALUES ('$nombres_rep', '', '$cedula_rep', '$telefono_rep', '$direccion_rep')";
    if (!mysqli_query($conexion, $sql_rep)) {
        die("Error creando representante: " . mysqli_error($conexion));
    }
    $id_rep = mysqli_insert_id($conexion);

    // 3. Crear Alumno (Usando la columna 'año')
    $sql_alu = "INSERT INTO alumnos (nombres, apellidos, cedula, año, sexo, usuario_id, id_representante) 
                VALUES ('$nombres', '$apellidos', '$cedula', '$año', '$sexo', '$usuario_id', '$id_rep')";

    if (mysqli_query($conexion, $sql_alu)) {
        header("Location: ../registrar_estudiante.php?status=success");
        exit();
    } else {
        die("Error final de registro: " . mysqli_error($conexion));
    }
}