<?php
session_start();
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $notas_editadas = $_POST['notas']; // Array: [nota_id => nuevo_puntaje]

    foreach ($notas_editadas as $nota_id => $nuevo_puntaje) {
        $id_n = mysqli_real_escape_string($conexion, $nota_id);
        $pts = mysqli_real_escape_string($conexion, $nuevo_puntaje);

        $sql = "UPDATE notas SET puntaje = '$pts' WHERE id = '$id_n'";
        mysqli_query($conexion, $sql);
    }

    // Volver atrás. Usamos referer para simplificar la vuelta
    header("Location: " . $_SERVER['HTTP_REFERER'] . "&status=updated");
    exit();
}