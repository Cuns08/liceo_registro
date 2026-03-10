<?php
session_start();
require_once('config/db.php');

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'profesor') {
    header("Location: index.php"); exit();
}

$id_materia = mysqli_real_escape_string($conexion, $_GET['materia']);
$año = mysqli_real_escape_string($conexion, $_GET['año']);
$fecha_sel = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');

// Obtener alumnos
$res_alumnos = mysqli_query($conexion, "SELECT * FROM alumnos WHERE año = '$año' ORDER BY apellidos ASC");

// Verificar si ya hay asistencia este día para cargar los datos (Modificar)
$asistencias_existentes = [];
$check_asis = mysqli_query($conexion, "SELECT id_alumno, estado FROM asistencia WHERE id_materia = '$id_materia' AND fecha = '$fecha_sel'");
while($row = mysqli_fetch_assoc($check_asis)) {
    $asistencias_existentes[$row['id_alumno']] = $row['estado'];
}

$es_edicion = !empty($asistencias_existentes);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asistencia - Liceo Silva</title>
    <style>
        :root { --prof-color: #7c3aed; --bg: #f3f4f6; --dark: #1e293b; --sidebar-width: 260px; --sidebar-collapsed: 85px; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; display: flex; }
        .sidebar { width: var(--sidebar-width); background: var(--dark); color: white; height: 100vh; padding: 20px; box-sizing: border-box; transition: all 0.4s; position: fixed; left: 0; top: 0; z-index: 1000; display: flex; flex-direction: column; }
        .sidebar.mini { width: var(--sidebar-collapsed); padding: 20px 10px; }
        .sidebar-logo { display: flex; align-items: center; gap: 15px; padding: 10px; border-bottom: 1px solid #334155; margin-bottom: 20px; }
        .sidebar-logo img { width: 40px; }
        .sidebar.mini h2, .sidebar.mini nav label { display: none; }
        .sidebar nav a { display: flex; align-items: center; color: #cbd5e0; text-decoration: none; padding: 15px; border-radius: 12px; transition: 0.3s; }
        .sidebar nav a:hover { background: #334155; color: white; }
        .main { flex: 1; margin-left: var(--sidebar-width); padding: 40px; transition: 0.4s; }
        .main.full { margin-left: var(--sidebar-collapsed); }
        .card { background: white; padding: 30px; border-radius: 25px; border: 3px solid var(--prof-color); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .btn-save { background: var(--prof-color); color: white; border: none; padding: 15px 30px; border-radius: 12px; cursor: pointer; font-weight: bold; width: 100%; margin-top: 20px; }
        .btn-delete { background: #ef4444; color: white; text-decoration: none; padding: 10px 20px; border-radius: 12px; font-weight: bold; display: inline-block; margin-top: 10px; text-align: center; width: 90%; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td, th { padding: 12px; border-bottom: 1px solid #f1f5f9; text-align: left; }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo"><img src="img/logo.png" alt=""> <h2>Liceo Silva</h2></div>
    <nav>
        <a href="dashboard_profesor.php"><span>📚</span> <label>Mis Materias</label></a>
        <a href="buscar_alumno.php"><span>🔍</span> <label>Buscar Alumno</label></a>
        <a href="auth/logout.php" style="color: #f87171; margin-top: 50px;"><span>🚪</span> <label>Salir</label></a>
    </nav>
</div>

<div class="main" id="main-content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>📅 Control de Asistencia</h1>
        <form method="GET">
            <input type="hidden" name="materia" value="<?=$id_materia?>">
            <input type="hidden" name="año" value="<?=$año?>">
            <input type="date" name="fecha" value="<?=$fecha_sel?>" onchange="this.form.submit()" style="padding: 10px; border-radius: 10px; border: 2px solid var(--prof-color);">
        </form>
    </div>

    <div class="card">
        <form action="auth/procesar_asistencia.php" method="POST">
            <input type="hidden" name="id_materia" value="<?=$id_materia?>">
            <input type="hidden" name="fecha" value="<?=$fecha_sel?>">
            <input type="hidden" name="año" value="<?=$año?>">

            <h3>Lista de Estudiantes (<?=$es_edicion ? 'Modificando Registro' : 'Nuevo Registro'?>)</h3>
            <table>
                <thead><tr><th>Estudiante</th><th>Estado</th></tr></thead>
                <tbody>
                    <?php while($alu = mysqli_fetch_assoc($res_alumnos)): 
                        $estado = isset($asistencias_existentes[$alu['id']]) ? $asistencias_existentes[$alu['id']] : 'Presente';
                    ?>
                    <tr>
                        <td><b><?=$alu['apellidos']?>, <?=$alu['nombres']?></b></td>
                        <td>
                            <label style="color: #10b981;"><input type="radio" name="asistencia[<?=$alu['id']?>]" value="Presente" <?=$estado=='Presente'?'checked':''?>> P</label>
                            <label style="color: #ef4444; margin-left: 15px;"><input type="radio" name="asistencia[<?=$alu['id']?>]" value="Ausente" <?=$estado=='Ausente'?'checked':''?>> A</label>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <button type="submit" name="accion" value="guardar" class="btn-save">
                <?=$es_edicion ? '💾 Actualizar Asistencia' : '✅ Guardar Asistencia'?>
            </button>
            
            <?php if($es_edicion): ?>
                <button type="submit" name="accion" value="eliminar" class="btn-delete" onclick="return confirm('¿Eliminar toda la asistencia de este día?')">
                    🗑️ Eliminar Registro del Día
                </button>
            <?php endif; ?>
        </form>
    </div>
</div>

<script src="js/sidebar.js"></script>
</body>
</html>