<?php
session_start();
require_once('config/db.php');

$id_materia = $_GET['materia'];
$titulo = $_GET['titulo'];
$año = $_GET['año'];
$lapso = $_GET['lapso'];

// Traemos las notas actuales de esa evaluación para editarlas
$query = "SELECT n.id as id_nota, a.nombres, a.apellidos, n.puntaje 
          FROM notas n 
          JOIN alumnos a ON n.id_alumno = a.id 
          WHERE n.id_materia = '$id_materia' AND n.titulo_evaluacion = '$titulo' AND n.lapso = '$lapso'";
$res_notas = mysqli_query($conexion, $query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Evaluación - Liceo Silva</title>
    <style>
        :root { --primario: #6366f1; --secundario: #a855f7; --borde: #e2e8f0; --fondo: #f8fafc; }
        body { font-family: 'Inter', sans-serif; background: var(--fondo); padding: 20px; }
        .container { max-width: 700px; margin: auto; }
        
        .btn-volver { background: #fff; color: #64748b; padding: 10px 18px; border-radius: 12px; text-decoration: none; font-weight: 600; border: 2px solid var(--borde); display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px; }

        .header-box { background: linear-gradient(135deg, var(--primario), var(--secundario)); color: white; padding: 25px; border-radius: 20px; margin-bottom: 25px; border: 4px solid rgba(255,255,255,0.2); }
        
        /* CUADRO DESTACADO */
        .glass-card { background: white; border-radius: 24px; border: 3px solid var(--primario); padding: 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }

        .fila-edit { display: flex; justify-content: space-between; align-items: center; padding: 12px; border-bottom: 1px solid #f1f5f9; }
        .input-nota { width: 70px; padding: 8px; border-radius: 10px; border: 2px solid var(--borde); text-align: center; font-weight: bold; color: var(--primario); }
        
        .btn-update { width: 100%; background: var(--primario); color: white; padding: 15px; border-radius: 12px; border: none; font-weight: bold; cursor: pointer; margin-top: 20px; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); }
    </style>
</head>
<body>

<div class="container">
    <a href="ver_seccion.php?materia=<?=$id_materia?>&año=<?=$año?>&lapso=<?=$lapso?>" class="btn-volver">⬅ Cancelar Edición</a>

    <div class="header-box">
        <h2 style="margin:0;">Modificar: <?php echo $titulo; ?></h2>
        <p style="margin:5px 0 0; opacity: 0.9;">Editando notas globales del Lapso <?php echo $lapso; ?></p>
    </div>

    <div class="glass-card">
        <form action="auth/actualizar_notas_grupal.php" method="POST">
            <input type="hidden" name="materia" value="<?=$id_materia?>">
            <input type="hidden" name="año" value="<?=$año?>">
            <input type="hidden" name="lapso" value="<?=$lapso?>">
            <input type="hidden" name="titulo_original" value="<?=$titulo?>">

            <label style="font-weight: bold; display: block; margin-bottom: 10px;">Nuevo Título (opcional):</label>
            <input type="text" name="nuevo_titulo" value="<?=$titulo?>" style="width:100%; padding:12px; border-radius:10px; border:2px solid #ddd; margin-bottom:20px;">

            <?php while($n = mysqli_fetch_assoc($res_notas)): ?>
            <div class="fila-edit">
                <span><?php echo $n['apellidos'].", ".$n['nombres']; ?></span>
                <input type="number" name="notas[<?php echo $n['id_nota']; ?>]" value="<?php echo $n['puntaje']; ?>" step="0.1" min="0" max="20" class="input-nota">
            </div>
            <?php endwhile; ?>

            <button type="submit" class="btn-update">✅ Guardar Cambios en todo el Salón</button>
            <button type="submit" name="eliminar_evaluacion" 
                    onclick="return confirm('¿ESTÁS SEGURO? Esto borrará las notas de todos los alumnos en esta evaluación.')" 
                    style="width: 100%; background: #ef4444; color: white; padding: 12px; border-radius: 12px; border: none; font-weight: bold; cursor: pointer; margin-top: 10px; opacity: 0.8;">
                🗑️ Eliminar esta Evaluación
            </button>
        </form>
    </div>
</div>

</body>
</html>