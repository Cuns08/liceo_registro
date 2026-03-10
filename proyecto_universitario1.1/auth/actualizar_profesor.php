<?php
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibimos los IDs y los datos nuevos
    $id_prof      = mysqli_real_escape_string($conexion, $_POST['id']);
    $nombres      = mysqli_real_escape_string($conexion, $_POST['nombres']);
    $apellidos    = mysqli_real_escape_string($conexion, $_POST['apellidos']);
    $cedula_nueva = mysqli_real_escape_string($conexion, $_POST['cedula']);
    $especialidad = mysqli_real_escape_string($conexion, $_POST['especialidad']);
    $telefono     = mysqli_real_escape_string($conexion, $_POST['telefono']);

    // 1. Buscamos el usuario_id asociado a este profesor
    $query_user = mysqli_query($conexion, "SELECT usuario_id FROM profesores WHERE id = '$id_prof'");
    $data_user  = mysqli_fetch_assoc($query_user);
    $usuario_id = $data_user['usuario_id'];

    // 2. Actualizamos la tabla de USUARIOS (por si cambió la cédula)
    $sql_update_user = "UPDATE usuarios SET cedula = '$cedula_nueva' WHERE id = '$usuario_id'";
    mysqli_query($conexion, $sql_update_user);

    // 3. Actualizamos la tabla de PROFESORES
    $sql_update_prof = "UPDATE profesores SET 
                        nombres = '$nombres', 
                        apellidos = '$apellidos', 
                        cedula = '$cedula_nueva', 
                        especialidad = '$especialidad', 
                        telefono = '$telefono' 
                        WHERE id = '$id_prof'";

    if (mysqli_query($conexion, $sql_update_prof)) {
        // Redirigimos al panel con mensaje de éxito
        header("Location: ../profesores.php?status=updated");
        exit();
    } else {
        die("Error al actualizar: " . mysqli_error($conexion));
    }
}
?>