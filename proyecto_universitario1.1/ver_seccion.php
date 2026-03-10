<?php
session_start();
require_once('config/db.php');

// Seguridad: Solo profesores
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'profesor') {
    header("Location: index.php");
    exit();
}

// Captura de variables
$id_materia = mysqli_real_escape_string($conexion, $_GET['materia']);
$año = isset($_GET['año']) ? mysqli_real_escape_string($conexion, $_GET['año']) : '';
$lapso = isset($_GET['lapso']) ? mysqli_real_escape_string($conexion, $_GET['lapso']) : 1;

// 1. Datos de la materia
$res_m = mysqli_query($conexion, "SELECT nombre FROM materias WHERE id = '$id_materia'");
$materia = mysqli_fetch_assoc($res_m);

// 2. Historial de Evaluaciones (Cuadro Izquierdo)
$query_eval = "SELECT titulo_evaluacion, fecha_registro 
               FROM notas 
               WHERE id_materia = '$id_materia' AND lapso = '$lapso'
               GROUP BY titulo_evaluacion 
               ORDER BY fecha_registro DESC";
$res_eval = mysqli_query($conexion, $query_eval);

// 3. Lista de Alumnos y su Promedio (Cuadro Derecho)
$query_alumnos = "SELECT a.id, a.cedula, a.nombres, a.apellidos, 
                  AVG(n.puntaje) as promedio_final,
                  COUNT(n.id) as total_notas
                  FROM alumnos a 
                  LEFT JOIN notas n ON a.id = n.id_alumno AND n.id_materia = '$id_materia' AND n.lapso = '$lapso'
                  WHERE a.año = '$año' 
                  GROUP BY a.id 
                  ORDER BY a.apellidos ASC";
$res_alumnos = mysqli_query($conexion, $query_alumnos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Sección - Liceo Silva</title>
    <style>
        :root { 
            --primario: #6366f1; --secundario: #a855f7; 
            --borde: #e2e8f0; --fondo: #f8fafc;
            --texto: #1e293b; --dark: #1e293b;
            --sidebar-width: 260px; --sidebar-collapsed: 85px;
        }

        body { font-family: 'Inter', sans-serif; background: var(--fondo); margin: 0; display: flex; color: var(--texto); overflow-x: hidden; }

        /* --- SIDEBAR --- */
        .sidebar { width: var(--sidebar-width); background: var(--dark); color: white; height: 100vh; padding: 20px; box-sizing: border-box; transition: all 0.4s; position: fixed; left: 0; top: 0; z-index: 1000; display: flex; flex-direction: column; }
        .sidebar.mini { width: var(--sidebar-collapsed); padding: 20px 10px; }
        .sidebar-logo { display: flex; align-items: center; gap: 15px; padding: 10px; margin-bottom: 30px; border-bottom: 1px solid #334155; }
        .sidebar-logo img { width: 45px; height: 45px; }
        .sidebar.mini h2, .sidebar.mini nav a label { opacity: 0; pointer-events: none; width: 0; display: none; }
        .sidebar nav a { display: flex; align-items: center; color: #cbd5e0; text-decoration: none; padding: 15px; border-radius: 12px; margin-bottom: 8px; transition: 0.3s; white-space: nowrap; }
        .sidebar nav a:hover { background: #334155; color: white; }
        .sidebar nav a .icon { font-size: 20px; min-width: 40px; display: flex; justify-content: center; }

        /* --- CONTENIDO PRINCIPAL --- */
        .main { flex: 1; margin-left: var(--sidebar-width); padding: 40px; transition: 0.4s; }
        .main.full { margin-left: var(--sidebar-collapsed); }

        .header-box { background: linear-gradient(135deg, var(--primario), var(--secundario)); color: white; padding: 35px; border-radius: 24px; margin: 25px 0; border: 4px solid rgba(255,255,255,0.2); box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2); }
        
        .grid-layout { display: grid; grid-template-columns: 1fr 1.6fr; gap: 30px; }
        
        .glass-card { background: white; border-radius: 20px; border: 3px solid var(--borde); padding: 25px; transition: 0.3s; }
        .glass-card:hover { border-color: var(--primario); }

        /* BOTONES */
        .btn-asistencia { background: white; color: var(--primario); padding: 12px 20px; border-radius: 12px; text-decoration: none; font-weight: bold; border: 2px solid var(--primario); display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; }
        .btn-asistencia:hover { background: #f5f3ff; transform: translateY(-2px); }

        .btn-cargar { background: var(--primario); color: white; padding: 12px 20px; border-radius: 12px; text-decoration: none; font-weight: bold; border: none; cursor: pointer; transition: 0.3s; }
        .btn-cargar:hover { opacity: 0.9; transform: translateY(-2px); }

        .btn-view-notas { background: #f0f7ff; color: var(--primario); padding: 8px 14px; border-radius: 10px; text-decoration: none; font-weight: 800; font-size: 0.7rem; border: 2px solid var(--primario); text-transform: uppercase; transition: 0.2s; }
        .btn-view-notas:hover { background: var(--primario); color: white; }

        .select-lapso { padding: 10px; border-radius: 10px; border: 2px solid var(--borde); font-weight: bold; color: var(--primario); cursor: pointer; }

        table { width: 100%; border-collapse: collapse; }
        td { padding: 14px 10px; border-bottom: 1px solid #f1f5f9; }
        .badge-promedio { padding: 5px 10px; border-radius: 8px; font-weight: bold; font-size: 0.85rem; }
        .aprobado { background: #f0fdf4; color: #166534; }
        .reprobado { background: #fef2f2; color: #991b1b; }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <img src="img/logo.png" alt="L"> 
        <h2>Liceo Silva</h2>
    </div>
    <nav>
        <a href="dashboard_profesor.php"><span class="icon">📚</span><label>Mis Materias</label></a>
        <a href="buscar_alumno.php"><span class="icon">🔍</span><label>Buscar Alumno</label></a>
        <a href="perfil_profesor.php"><span class="icon">👤</span><label>Mi Perfil</label></a>
        <div style="margin-top: auto; padding-top: 50px;">
            <a href="auth/logout.php" style="color: #f87171;"><span class="icon">🚪</span><label>Cerrar Sesión</label></a>
        </div>
    </nav>
</div>

<div class="main" id="main-content">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <form method="GET">
            <input type="hidden" name="materia" value="<?=$id_materia?>">
            <input type="hidden" name="año" value="<?=$año?>">
            <select name="lapso" class="select-lapso" onchange="this.form.submit()">
                <option value="1" <?=$lapso==1?'selected':''?>>1er Lapso</option>
                <option value="2" <?=$lapso==2?'selected':''?>>2do Lapso</option>
                <option value="3" <?=$lapso==3?'selected':''?>>3er Lapso</option>
            </select>
        </form>
        
        <div style="display: flex; gap: 12px;">
            <a href="asistencia.php?materia=<?=$id_materia?>&año=<?=$año?>" class="btn-asistencia">
                📅 Pasar Asistencia
            </a>
            <a href="registrar_notas.php?materia=<?=$id_materia?>&año=<?=$año?>&lapso=<?=$lapso?>" class="btn-cargar">
                ➕ Nueva Evaluación
            </a>
        </div>
    </div>

    <div class="header-box">
        <h1 style="margin:0;"><?php echo $materia['nombre']; ?></h1>
        <p style="margin:5px 0 0; opacity: 0.9;">Sección: <?php echo $año; ?> Año | Lapso <?php echo $lapso; ?></p>
    </div>

    <div class="grid-layout">
        <div class="glass-card">
            <h3 style="margin-top:0; color:var(--primario);">📋 Evaluaciones Grupales</h3>
            <table>
                <?php while($ev = mysqli_fetch_assoc($res_eval)): ?>
                <tr>
                    <td><b><?=$ev['titulo_evaluacion']?></b></td>
                    <td style="text-align:right;">
                        <a href="editar_notas.php?materia=<?=$id_materia?>&titulo=<?=urlencode($ev['titulo_evaluacion'])?>&año=<?=$año?>&lapso=<?=$lapso?>" style="text-decoration:none;">✏️</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <div class="glass-card">
            <h3 style="margin-top:0; color:var(--primario);">👨‍🎓 Estudiantes</h3>
            <table>
                <thead>
                    <tr style="font-size: 0.75rem; color: #94a3b8; text-align: left;">
                        <th>ALUMNO</th>
                        <th style="text-align:center;">PROM.</th>
                        <th style="text-align:right;">ACCIÓN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($alu = mysqli_fetch_assoc($res_alumnos)): 
                        $prom = ($alu['promedio_final']) ? round($alu['promedio_final'], 2) : 0;
                        $clase = ($prom >= 9.5) ? 'aprobado' : 'reprobado';
                    ?>
                    <tr>
                        <td>
                            <b><?=$alu['apellidos']?></b><br>
                            <small style="color:#64748b;"><?=$alu['nombres']?></small>
                        </td>
                        <td style="text-align:center;">
                            <span class="badge-promedio <?=$clase?>">
                                <?= ($alu['total_notas'] > 0) ? $prom : 'S/N' ?>
                            </span>
                        </td>
                        <td style="text-align:right;">
                            <a href="perfil_estudiante_completo.php?id=<?=$alu['id']?>" class="btn-view-notas">
                                👁️ Ver Notas
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="js/sidebar.js"></script>
</body>
</html>