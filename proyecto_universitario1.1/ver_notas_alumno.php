<?php
session_start();
require_once('config/db.php');

$id_alumno = mysqli_real_escape_string($conexion, $_GET['id_alumno']);
$id_materia = mysqli_real_escape_string($conexion, $_GET['materia']);
$lapso = isset($_GET['lapso']) ? mysqli_real_escape_string($conexion, $_GET['lapso']) : 1;
$año = isset($_GET['año']) ? mysqli_real_escape_string($conexion, $_GET['año']) : '';

// Datos del alumno
$res_a = mysqli_query($conexion, "SELECT nombres, apellidos FROM alumnos WHERE id = '$id_alumno'");
$alumno = mysqli_fetch_assoc($res_a);

// Obtener notas individuales de este alumno en esta materia/lapso
$query_notas = "SELECT id, titulo_evaluacion, puntaje, fecha_registro FROM notas 
                WHERE id_alumno = '$id_alumno' AND id_materia = '$id_materia' AND lapso = '$lapso'
                ORDER BY fecha_registro DESC";
$res_notas = mysqli_query($conexion, $query_notas);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Notas</title>
    <style>
        :root { 
            --primario: #6366f1; --secundario: #a855f7; 
            --borde: #e2e8f0; --fondo: #f8fafc;
            --peligro: #ef4444;
        }
        body { font-family: 'Inter', sans-serif; background: var(--fondo); padding: 40px; margin: 0; }
        
        /* Contenedor tipo Cuadro Destacado */
        .modal-box { 
            max-width: 600px; margin: auto; background: white; 
            padding: 35px; border-radius: 24px; 
            border: 3px solid var(--primario); /* Borde destacado indigo */
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); 
        }

        .header-alumno { border-bottom: 2px solid #f1f5f9; padding-bottom: 20px; margin-bottom: 20px; }
        .header-alumno h2 { margin: 0; color: #1e293b; font-size: 1.5rem; }
        .header-alumno p { margin: 5px 0 0; color: #64748b; font-weight: 500; }

        /* Filas de Notas */
        .nota-item { 
            display: flex; justify-content: space-between; align-items: center; 
            padding: 15px; background: #fff; border: 2px solid var(--borde); 
            border-radius: 15px; margin-bottom: 12px; transition: 0.3s;
        }
        .nota-item:hover { border-color: var(--secundario); background: #fdfaff; }

        .info-nota b { color: #1e293b; display: block; }
        .info-nota small { color: #94a3b8; font-size: 0.75rem; }

        .puntaje-badge { 
            background: #f5f3ff; color: var(--primario); 
            padding: 8px 15px; border-radius: 10px; 
            font-weight: 800; font-size: 1.1rem; border: 1px solid #ddd;
        }

        /* Botones de Acción */
        .actions { display: flex; gap: 8px; margin-left: 15px; }
        .btn-action { 
            text-decoration: none; padding: 8px; border-radius: 8px; 
            background: #f8fafc; border: 1px solid var(--borde); font-size: 14px; 
        }
        .btn-action:hover { background: #eee; }

        .btn-cerrar { 
            display: block; text-align: center; margin-top: 25px; 
            background: var(--primario); color: white; padding: 15px; 
            border-radius: 12px; text-decoration: none; font-weight: bold; 
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }
    </style>
</head>
<body>

<div class="modal-box">
    <div class="header-alumno">
        <h2><?php echo $alumno['apellidos'].", ".$alumno['nombres']; ?></h2>
        <p>Desglose de Calificaciones - Lapso <?php echo $lapso; ?></p>
    </div>

    <?php if(mysqli_num_rows($res_notas) > 0): ?>
        <?php while($n = mysqli_fetch_assoc($res_notas)): ?>
        <div class="nota-item">
            <div class="info-nota">
                <b><?php echo $n['titulo_evaluacion']; ?></b>
                <small>Fecha: <?php echo date('d/m/Y', strtotime($n['fecha_registro'])); ?></small>
            </div>
            
            <div style="display: flex; align-items: center;">
                <span class="puntaje-badge"><?php echo $n['puntaje']; ?></span>
                
                <div class="actions">
                    <a href="editar_nota_unica.php?id_nota=<?=$n['id']?>&materia=<?=$id_materia?>&lapso=<?=$lapso?>&año=<?=$año?>&id_alumno=<?=$id_alumno?>" class="btn-action" title="Editar">✏️</a>
                    
                    <a href="auth/eliminar_nota_unica.php?id_nota=<?=$n['id']?>&id_alumno=<?=$id_alumno?>&materia=<?=$id_materia?>&lapso=<?=$lapso?>&año=<?=$año?>" 
                       class="btn-action" style="color:red;" onclick="return confirm('¿Eliminar solo esta nota?')">🗑️</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; color:#94a3b8; padding:20px;">No hay notas registradas para este lapso.</p>
    <?php endif; ?>
    
    <a href="ver_seccion.php?materia=<?=$id_materia?>&año=<?=$año?>&lapso=<?=$lapso?>" class="btn-cerrar">Cerrar y Volver</a>
</div>

</body>
</html>