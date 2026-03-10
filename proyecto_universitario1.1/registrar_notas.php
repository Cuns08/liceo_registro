<?php
session_start();
require_once('config/db.php');

$id_materia = mysqli_real_escape_string($conexion, $_GET['materia']);
$año = mysqli_real_escape_string($conexion, $_GET['año']);
$lapso = isset($_GET['lapso']) ? mysqli_real_escape_string($conexion, $_GET['lapso']) : 1;

// Datos de la materia
$res_m = mysqli_query($conexion, "SELECT nombre FROM materias WHERE id = '$id_materia'");
$materia = mysqli_fetch_assoc($res_m);

// Lista de alumnos
$query_alumnos = "SELECT id, cedula, nombres, apellidos FROM alumnos WHERE año = '$año' ORDER BY apellidos ASC";
$res_alumnos = mysqli_query($conexion, $query_alumnos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cargar Notas - Liceo Silva</title>
    <style>
        :root { 
            --primario: #6366f1; --secundario: #a855f7; 
            --borde: #e2e8f0; --fondo: #f8fafc;
            --texto: #334155;
        }
        body { font-family: 'Inter', sans-serif; background: var(--fondo); margin: 0; padding: 20px; color: var(--texto); }
        .container { max-width: 800px; margin: auto; }
        
        /* Botón de regreso estilizado */
        .btn-volver { background: #fff; color: #64748b; padding: 10px 18px; border-radius: 12px; text-decoration: none; font-weight: 600; border: 2px solid var(--borde); transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px; }
        .btn-volver:hover { border-color: var(--primario); color: var(--primario); background: #f5f3ff; transform: translateX(-5px); }

        /* Cabecera con Degradado */
        .header-box { background: linear-gradient(135deg, var(--primario), var(--secundario)); color: white; padding: 30px; border-radius: 24px; margin-bottom: 30px; box-shadow: 0 10px 25px -5px rgba(99, 102, 241, 0.4); border: 4px solid rgba(255,255,255,0.2); }
        
        /* CUADRO PRINCIPAL (El que faltaba destacar) */
        .glass-card { background: white; border-radius: 24px; border: 3px solid var(--borde); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); padding: 35px; transition: 0.3s; }
        .glass-card:focus-within { border-color: var(--primario); box-shadow: 0 20px 25px -5px rgba(99, 102, 241, 0.1); }

        .label-style { display: block; font-weight: 800; margin-bottom: 12px; color: #1e293b; font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.5px; }
        
        /* Inputs destacados */
        .input-text { width: 100%; padding: 15px; border-radius: 15px; border: 2px solid var(--borde); font-size: 1rem; box-sizing: border-box; transition: 0.3s; background: #f8fafc; font-weight: 500; }
        .input-text:focus { border-color: var(--primario); outline: none; background: #fff; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); }

        /* Fila de Alumnos */
        .fila-alumno { display: flex; justify-content: space-between; align-items: center; padding: 15px; background: #fff; border-radius: 15px; border: 2px solid #f1f5f9; margin-bottom: 10px; transition: 0.2s; }
        .fila-alumno:hover { border-color: var(--primario); background: #f5f3ff; }
        
        .input-nota { width: 85px; padding: 10px; border-radius: 12px; border: 2px solid var(--borde); text-align: center; font-weight: 800; font-size: 1.1rem; color: var(--primario); transition: 0.3s; }
        .input-nota:focus { border-color: var(--primario); background: white; }

        /* Botón Publicar */
        .btn-publicar { width: 100%; background: linear-gradient(to right, var(--primario), var(--secundario)); color: white; padding: 18px; border-radius: 18px; border: none; font-size: 1.2rem; font-weight: 800; cursor: pointer; transition: 0.3s; margin-top: 25px; box-shadow: 0 8px 15px rgba(99, 102, 241, 0.3); display: flex; align-items: center; justify-content: center; gap: 10px; }
        .btn-publicar:hover { transform: translateY(-3px); box-shadow: 0 12px 20px rgba(99, 102, 241, 0.4); opacity: 0.95; }
    </style>
</head>
<body>

<div class="container">
    <a href="ver_seccion.php?materia=<?=$id_materia?>&año=<?=$año?>&lapso=<?=$lapso?>" class="btn-volver">⬅ Cancelar y Volver</a>

    <div class="header-box">
        <h1 style="margin:0; font-size: 1.8rem;">Cargar Calificaciones</h1>
        <p style="margin: 5px 0 0; opacity: 0.85;">Materia: <b><?=$materia['nombre']?></b> | Lapso: <b><?=$lapso?></b></p>
    </div>

    <div class="glass-card">
        <form action="auth/guardar_notas.php" method="POST">
            <input type="hidden" name="id_materia" value="<?=$id_materia?>">
            <input type="hidden" name="año" value="<?=$año?>">
            <input type="hidden" name="lapso" value="<?=$lapso?>">

            <div style="margin-bottom: 35px;">
                <label class="label-style">Título de la Evaluación:</label>
                <input type="text" name="titulo" class="input-text" placeholder="Ej: Examen de Matrices, Taller de Ecuaciones..." required>
            </div>

            <label class="label-style">Puntaje por Estudiante (00 - 20):</label>
            <div style="margin-top: 15px;">
                <?php while($alu = mysqli_fetch_assoc($res_alumnos)): ?>
                <div class="fila-alumno">
                    <div>
                        <div style="font-weight: 700; color: #1e293b;"><?php echo $alu['apellidos'] . ", " . $alu['nombres']; ?></div>
                        <small style="color: #94a3b8; font-weight: 600;">C.I: <?php echo $alu['cedula']; ?></small>
                    </div>
                    <input type="number" name="notas[<?php echo $alu['id']; ?>]" 
                           class="input-nota" step="0.1" min="0" max="20" placeholder="0.0" required>
                </div>
                <?php endwhile; ?>
            </div>

            <button type="submit" class="btn-publicar">🚀 Publicar Todas las Notas</button>
        </form>
    </div>
</div>

</body>
</html>