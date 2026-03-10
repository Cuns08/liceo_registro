<?php
// Credenciales de la base de datos
$host = "localhost";    // Por lo general es localhost en XAMPP/WampServer
$user = "root";         // Usuario por defecto en entornos locales
$pass = "";             // Por defecto la contraseña está vacía en XAMPP
$db   = "liceo_sistema"; // El nombre que le pusimos en el SQL anterior

// Crear la conexión
$conexion = mysqli_connect($host, $user, $pass, $db);

// Verificar la conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Configurar el juego de caracteres a UTF-8 para evitar problemas con acentos y ñ
mysqli_set_charset($conexion, "utf8");
?>