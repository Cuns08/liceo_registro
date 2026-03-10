<?php
session_start();
require_once('config/db.php');

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'profesor') {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['usuario_id'];
$sql_prof = "SELECT * FROM profesores WHERE usuario_id = '$id_usuario'";
$res_prof = mysqli_query($conexion, $sql_prof);
$profesor = mysqli_fetch_assoc($res_prof);
$id_profesor = $profesor['id'];

$query_materias = "SELECT m.*, 
                  (SELECT COUNT(*) FROM alumnos a WHERE a.año = m.año) as total_alumnos 
                  FROM materias m 
                  WHERE m.id_profesor = '$id_profesor' 
                  ORDER BY m.año ASC";
$res_materias = mysqli_query($conexion, $query_materias);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Docente - Liceo Silva</title>
    <style>
        :root { 
            --prof-color: #7c3aed; 
            --bg: #f3f4f6; 
            --dark: #1e293b; 
            --sidebar-width: 260px;
            --sidebar-collapsed: 85px;
        }

        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; display: flex; overflow-x: hidden; }

        /* --- SIDEBAR ANIMADO --- */
        .sidebar { 
            width: var(--sidebar-width); 
            background: var(--dark); 
            color: white; 
            height: 100vh; 
            padding: 20px; 
            box-sizing: border-box; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: fixed;
            left: 0; top: 0; z-index: 1000;
            display: flex; flex-direction: column;
        }

        .sidebar.mini { width: var(--sidebar-collapsed); padding: 20px 10px; }

        .sidebar-logo { 
            display: flex; align-items: center; gap: 15px; padding: 10px;
            margin-bottom: 30px; border-bottom: 1px solid #334155; overflow: hidden;
        }

        .sidebar-logo img { width: 45px; min-width: 45px; height: 45px; object-fit: contain; }
        .sidebar-logo h2 { font-size: 1.1rem; color: #a5b4fc; white-space: nowrap; transition: 0.3s; }

        .sidebar.mini h2, .sidebar.mini nav a label { opacity: 0; pointer-events: none; width: 0; }

        .sidebar nav a { 
            display: flex; align-items: center; color: #cbd5e0; text-decoration: none; 
            padding: 15px; border-radius: 12px; margin-bottom: 8px; transition: 0.3s; white-space: nowrap;
        }

        .sidebar nav a:hover, .active { background: #334155; color: white; }
        .sidebar nav a .icon { font-size: 20px; min-width: 40px; display: flex; justify-content: center; }

        /* --- CONTENIDO --- */
        .main { flex: 1; margin-left: var(--sidebar-width); padding: 40px; transition: 0.4s; }
        .main.full { margin-left: var(--sidebar-collapsed); }

        .welcome-card { 
            background: white; padding: 30px; border-radius: 25px; 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); 
            margin-bottom: 35px; display: flex; align-items: center; gap: 20px;
        }

        .avatar { 
            width: 65px; height: 65px; background: linear-gradient(135deg, var(--prof-color), #a855f7); 
            color: white; border-radius: 20px; display: flex; align-items: center; 
            justify-content: center; font-size: 28px; font-weight: bold; 
        }

        .grid-materias { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 25px; }
        
        .materia-card { 
            background: white; padding: 25px; border-radius: 20px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.02); transition: 0.3s; border: 2px solid transparent;
        }
        
        .materia-card:hover { transform: translateY(-8px); border-color: var(--prof-color); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }

        .btn-ver { 
            display: block; text-align: center; background: var(--prof-color); 
            color: white; padding: 12px; border-radius: 12px; text-decoration: none; 
            font-size: 14px; font-weight: bold; margin-top: 15px;
        }

        .badge { background: #f5f3ff; color: var(--prof-color); padding: 5px 12px; border-radius: 8px; font-size: 12px; font-weight: 800; }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <img src="img/logo.png" alt="Logo"> 
        <h2>Liceo Silva</h2>
    </div>

    <nav>
        <a href="dashboard_profesor.php" class="active">
            <span class="icon">📚</span>
            <label>Mis Materias</label>
        </a>
        <a href="buscar_alumno.php">
            <span class="icon">🔍</span>
            <label>Buscar Alumno</label>
        </a>
        <a href="perfil_profesor.php">
            <span class="icon">👤</span>
            <label>Mi Perfil</label>
        </a>
        
        <div style="margin-top: auto; padding-top: 50px;">
            <a href="auth/logout.php" style="color: #f87171;">
                <span class="icon">🚪</span>
                <label>Cerrar Sesión</label>
            </a>
        </div>
    </nav>
</div>

<div class="main" id="main-content">
    <div class="welcome-card">
        <div class="avatar"><?php echo substr($profesor['nombres'], 0, 1); ?></div>
        <div>
            <h1 style="margin:0; letter-spacing: -1px;">¡Buen día, Prof. <?php echo $profesor['apellidos']; ?>!</h1>
            <p style="margin:5px 0 0; color: #64748b; font-weight: 500;">Panel de control académico.</p>
        </div>
    </div>

    <h2 style="color: var(--dark); margin-bottom: 25px; font-size: 1.3rem;">Materias Asignadas</h2>

    <div class="grid-materias">
        <?php if(mysqli_num_rows($res_materias) > 0): ?>
            <?php while($m = mysqli_fetch_assoc($res_materias)): ?>
                <div class="materia-card">
                    <span class="badge"><?php echo $m['año']; ?>° Año</span>
                    <h3 style="margin: 15px 0 10px; font-size: 1.4rem;"><?php echo $m['nombre']; ?></h3>
                    <div style="color: #64748b; font-size: 14px; margin-bottom: 20px;">
                        👥 Estudiantes: <b><?php echo $m['total_alumnos']; ?></b>
                    </div>
                    <a href="ver_seccion.php?año=<?php echo $m['año']; ?>&materia=<?php echo $m['id']; ?>" class="btn-ver">Gestionar Sección →</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 60px; background: white; border-radius: 30px;">
                <p style="color: #94a3b8;">No hay materias asignadas.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="js/sidebar.js"></script>

</body>
</html>