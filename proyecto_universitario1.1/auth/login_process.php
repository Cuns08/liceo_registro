<?php
session_start();
require_once('../config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cedula = mysqli_real_escape_string($conexion, $_POST['cedula']);
    $password = $_POST['password'];

    // Buscamos el usuario y su rol
    $sql = "SELECT u.*, r.nombre AS rol_nombre 
            FROM usuarios u 
            JOIN roles r ON u.rol_id = r.id 
            WHERE u.cedula = '$cedula'";
    
    $res = mysqli_query($conexion, $sql);

    if ($user = mysqli_fetch_assoc($res)) {
        if ($password === $user['password']) {
            
            // GUARDAR SESIÓN
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['rol'] = strtolower($user['rol_nombre']); // Lo pasamos a minúsculas
            $_SESSION['nombre'] = $user['nombre'];

            // Forzar guardado
            session_write_close(); 
            session_start();

            $rol = $_SESSION['rol'];

            // REDIRECCIÓN DINÁMICA
            if ($rol == 'admin' || $rol == 'administrador') {
                header("Location: ../dashboard_admin.php");
                exit();
            } 
            elseif ($rol == 'profesor') {
                header("Location: ../dashboard_profesor.php");
                exit();
            } 
            // Aquí aceptamos cualquier variante de nombre de rol para el estudiante
            elseif ($rol == 'estudiante' || $rol == 'alumno') {
                header("Location: ../dashboard_alumno.php");
                exit();
            } 
            else {
                // Si llega aquí, es que el rol no coincide con ninguno de arriba
                die("Error: El rol encontrado es '$rol'. No coincide con admin, profesor o alumno.");
            }

        } else {
            // Contraseña mal
            header("Location: ../index.php?error=1");
            exit();
        }
    } else {
        // Usuario no existe
        header("Location: ../index.php?error=1");
        exit();
    }
}