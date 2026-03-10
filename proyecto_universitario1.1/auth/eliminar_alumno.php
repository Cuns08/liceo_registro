<?php
require_once('../config/db.php');

if (isset($_GET['id'])) {
    $id_alumno = mysqli_real_escape_string($conexion, $_GET['id']);

    // 1. BUSCAR LOS IDS RELACIONADOS ANTES DE BORRAR
    // Necesitamos el usuario_id y el id_representante para saber qué más borrar
    $query_ids = "SELECT usuario_id, id_representante FROM alumnos WHERE id = '$id_alumno'";
    $resultado = mysqli_query($conexion, $query_ids);
    $datos = mysqli_fetch_assoc($resultado);

    if ($datos) {
        $id_usuario = $datos['usuario_id'];
        $id_rep = $datos['id_representante'];

        // 2. ELIMINAR AL ALUMNO PRIMERO
        // Esto libera las restricciones de llave foránea
        mysqli_query($conexion, "DELETE FROM alumnos WHERE id = '$id_alumno'");

        // 3. ELIMINAR AL REPRESENTANTE
        // Ahora que el alumno no existe, podemos borrar al representante sin errores
        if ($id_rep) {
            mysqli_query($conexion, "DELETE FROM representantes WHERE id = '$id_rep'");
        }

        // 4. ELIMINAR EL USUARIO
        // Borramos su cuenta para que la cédula quede libre para un nuevo registro
        if ($id_usuario) {
            mysqli_query($conexion, "DELETE FROM usuarios WHERE id = '$id_usuario'");
        }
    }

    // Redirigir con mensaje de éxito
    header("Location: ../alumnos.php?status=eliminado_total");
    exit();
}
?>