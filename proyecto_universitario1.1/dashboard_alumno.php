<?php
session_start();
// La ruta debe ser exacta. Si db.php está dentro de config/, esto es correcto:
require_once('config/db.php'); 

if (!isset($_SESSION['rol']) || ($_SESSION['rol'] !== 'estudiante' && $_SESSION['rol'] !== 'alumno')) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['usuario_id'];

// Obtener datos del alumno
$sql_alu = "SELECT * FROM alumnos WHERE usuario_id = '$id_usuario'";
$res_alu = mysqli_query($conexion, $sql_alu);
$alumno = mysqli_fetch_assoc($res_alu);

// Si esto falla, el amarillo del editor es por una mala vinculación en la BD
if (!$alumno) { 
    die("Error crítico: Tu usuario no tiene un perfil de alumno vinculado en la base de datos."); 
}

$id_alumno = $alumno['id'];
$año_actual = $alumno['año'];

// Materias con el mismo JOIN que usa el maestro
$query_materias = "SELECT m.*, p.nombres as prof_nom, p.apellidos as prof_ape 
                  FROM materias m 
                  JOIN profesores p ON m.id_profesor = p.id 
                  WHERE m.año = '$año_actual'";
$res_materias = mysqli_query($conexion, $query_materias);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Estudiantil | Liceo Silva</title>
    <style>
        :root { --primary: #4f46e5; --dark: #0f172a; --bg: #f1f5f9; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; display: flex; }
        
        /* Sidebar Estilo Maestro */
        .sidebar { width: 280px; background: var(--dark); color: white; height: 100vh; position: fixed; padding: 30px 20px; box-sizing: border-box; }
        .sidebar h2 { font-size: 1.5rem; text-align: center; background: linear-gradient(to right, #818cf8, #c084fc); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 40px; }
        .sidebar nav a { color: #94a3b8; text-decoration: none; display: block; padding: 12px; border-radius: 12px; margin-bottom: 8px; transition: 0.3s; }
        .sidebar nav a:hover, .active { background: rgba(255,255,255,0.1); color: white !important; transform: translateX(5px); }
        .active { background: var(--primary) !important; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); }

        /* Main Content */
        .main { flex: 1; margin-left: 280px; padding: 40px; }
        .banner { background: linear-gradient(135deg, var(--primary), #6366f1); color: white; padding: 40px; border-radius: 24px; margin-bottom: 30px; box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2); }
        .card { background: white; padding: 30px; border-radius: 24px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        
        .subject-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .subject-card { background: #f8fafc; padding: 20px; border-radius: 16px; border: 1px solid #f1f5f9; transition: 0.3s; }
        .subject-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .btn-view { display: inline-block; margin-top: 15px; padding: 8px 16px; background: white; color: var(--primary); border: 2px solid var(--primary); border-radius: 10px; text-decoration: none; font-weight: bold; font-size: 0.85rem; }
        .btn-view:hover { background: var(--primary); color: white; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <h2>Liceo Silva</h2>
        <nav>
            <a href="dashboard_alumno.php" class="active">📊 Mi Resumen</a>
            <a href="ver_notas_alumnos.php">📝 Mis Notas</a>
            <a href="horarios.php">📅 Horarios</a>
            <a href="auth/logout.php" style="margin-top:100px; color:#f87171;">🚪 Salir</a>
        </nav>
    </aside>

    <main class="main">
        <div class="banner">
            <h1 style="margin:0;">¡Hola, <?php echo $alumno['nombres']; ?>! 👋</h1>
            <p style="margin:10px 0 0; opacity:0.9;">Panel de Control Estudiantil - <b><?php echo $año_actual; ?></b></p>
        </div>

        <div class="card">
            <h3 style="margin-top:0; color:var(--dark);">📚 Tus Materias Inscritas</h3>
            <div class="subject-grid">
                <?php while($m = mysqli_fetch_assoc($res_materias)): ?>
                <div class="subject-card">
                    <b style="font-size:1.1rem; color:var(--dark);"><?php echo $m['nombre']; ?></b><br>
                    <span style="color:#64748b; font-size:0.9rem;">Profesor: <?php echo $m['prof_nom'] . " " . $m['prof_ape']; ?></span><br>
                    <a href="ver_notas_alumnos.php?materia=<?php echo $m['id']; ?>" class="btn-view">VER EVALUACIONES</a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </main>
</body>
</html>