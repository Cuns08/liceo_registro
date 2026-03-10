<?php 
session_start();
require_once('config/db.php');

if(!isset($_GET['id'])) { header("Location: profesores.php"); exit(); }

$id = mysqli_real_escape_string($conexion, $_GET['id']);
$res = mysqli_query($conexion, "SELECT * FROM profesores WHERE id = '$id'");
$p = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Profesor</title>
    <style>
        :root { --prof-color: #7c3aed; --bg: #f8fafc; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); display: flex; justify-content: center; padding: 40px; }
        .card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 500px; border-top: 5px solid var(--prof-color); }
        .input-group { margin-bottom: 15px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #64748b; margin-bottom: 5px; }
        input { width: 100%; padding: 12px; border: 1px solid #cbd5e0; border-radius: 10px; box-sizing: border-box; }
        .btn-save { width: 100%; padding: 15px; background: var(--prof-color); color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>

<div class="card">
    <a href="profesores.php" style="text-decoration:none; color:var(--prof-color);">← Volver</a>
    <h2>Modificar Datos del Profesor</h2>

    <form action="auth/actualizar_profesor.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">

        <div class="input-group">
            <label>Nombres</label>
            <input type="text" name="nombres" value="<?php echo $p['nombres']; ?>" required>
        </div>
        <div class="input-group">
            <label>Apellidos</label>
            <input type="text" name="apellidos" value="<?php echo $p['apellidos']; ?>" required>
        </div>
        <div class="input-group">
            <label>Cédula</label>
            <input type="text" name="cedula" value="<?php echo $p['cedula']; ?>" required>
        </div>
        <div class="input-group">
            <label>Especialidad</label>
            <input type="text" name="especialidad" value="<?php echo $p['especialidad']; ?>">
        </div>
        <div class="input-group">
            <label>Teléfono</label>
            <input type="text" name="telefono" value="<?php echo $p['telefono']; ?>">
        </div>
        
        <button type="submit" class="btn-save">Guardar Cambios</button>
    </form>
</div>

</body>
</html>