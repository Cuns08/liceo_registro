<?php
session_start();
require_once('config/db.php');

$id_nota = mysqli_real_escape_string($conexion, $_GET['id_nota']);
$id_alumno = $_GET['id_alumno'];
$id_materia = $_GET['materia'];
$lapso = $_GET['lapso'];
$año = $_GET['año'];

$res = mysqli_query($conexion, "SELECT n.*, a.nombres, a.apellidos 
                                FROM notas n 
                                JOIN alumnos a ON n.id_alumno = a.id 
                                WHERE n.id = '$id_nota'");
$nota = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Corregir Calificación</title>
    <style>
        :root { 
            --primario: #6366f1; --secundario: #a855f7; 
            --borde: #e2e8f0; --fondo: #f1f5f9;
        }
        body { font-family: 'Inter', sans-serif; background: var(--fondo); display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        
        /* CUADRO DESTACADO CON DOBLE BORDE */
        .edit-container { 
            width: 100%; max-width: 450px; background: white; 
            padding: 40px; border-radius: 30px; 
            border: 4px solid var(--primario); /* Borde muy destacado */
            box-shadow: 0 25px 50px -12px rgba(99, 102, 241, 0.25);
            position: relative;
        }

        .btn-cancelar { position: absolute; top: 20px; right: 25px; text-decoration: none; color: #94a3b8; font-weight: bold; font-size: 1.2rem; transition: 0.3s; }
        .btn-cancelar:hover { color: #ef4444; }

        .info-header { text-align: center; margin-bottom: 30px; }
        .info-header h2 { margin: 0; color: var(--primario); font-size: 1.5rem; letter-spacing: -1px; }
        .info-header p { margin: 5px 0; color: #64748b; font-size: 0.9rem; }

        .nota-actual-box { background: #f8fafc; border: 2px dashed var(--borde); border-radius: 15px; padding: 15px; text-align: center; margin-bottom: 25px; }
        
        .label-input { display: block; text-align: center; font-weight: 800; color: #1e293b; font-size: 0.8rem; text-transform: uppercase; margin-bottom: 10px; }

        .input-grande { 
            width: 100%; padding: 20px; border-radius: 20px; 
            border: 3px solid var(--borde); font-size: 2.5rem; 
            text-align: center; font-weight: 900; color: var(--primario);
            background: #fdfaff; transition: 0.3s; box-sizing: border-box;
        }
        .input-grande:focus { border-color: var(--secundario); outline: none; background: white; box-shadow: 0 0 0 5px rgba(168, 85, 247, 0.1); }

        .btn-guardar { 
            width: 100%; background: linear-gradient(135deg, var(--primario), var(--secundario)); 
            color: white; padding: 18px; border-radius: 18px; border: none; 
            font-size: 1.1rem; font-weight: bold; cursor: pointer; 
            transition: 0.3s; margin-top: 20px; box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.4);
        }
        .btn-guardar:hover { transform: translateY(-3px); box-shadow: 0 15px 20px -3px rgba(99, 102, 241, 0.5); opacity: 0.9; }
    </style>
</head>
<body>

<div class="edit-container">
    <a href="ver_notas_alumno.php?id_alumno=<?=$id_alumno?>&materia=<?=$id_materia?>&lapso=<?=$lapso?>&año=<?=$año?>" class="btn-cancelar">✕</a>
    
    <div class="info-header">
        <h2>Modificar Nota</h2>
        <p><b><?=$nota['apellidos']?>, <?=$nota['nombres']?></b></p>
        <span style="background: #eef2ff; color: #4338ca; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; border: 1px solid #c7d2fe;">
            <?=$nota['titulo_evaluacion']?>
        </span>
    </div>

    <div class="nota-actual-box">
        <small style="color:#94a3b8; font-weight:bold;">Nota registrada anteriormente:</small>
        <div style="font-size: 1.2rem; font-weight: 800; color: #64748b;"><?=$nota['puntaje']?> pts</div>
    </div>

    <form action="auth/actualizar_nota_unica.php" method="POST">
        <input type="hidden" name="id_nota" value="<?=$id_nota?>">
        <input type="hidden" name="id_alumno" value="<?=$id_alumno?>">
        <input type="hidden" name="materia" value="<?=$id_materia?>">
        <input type="hidden" name="lapso" value="<?=$lapso?>">
        <input type="hidden" name="año" value="<?=$año?>">

        <label class="label-input">Nueva Calificación</label>
        <input type="number" name="nuevo_puntaje" value="<?=$nota['puntaje']?>" 
               step="0.1" min="0" max="20" class="input-grande" autofocus required>

        <button type="submit" class="btn-guardar">💾 Actualizar Registro</button>
    </form>
</div>

</body>
</html>