<?php
session_start();
if (!isset($_SESSION['rol'])) {
    header("Location: index.php");
    exit();
}
require_once('config/db.php');
$rol = $_SESSION['rol'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manual de Ayuda | Liceo Silva</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e40af;
            --dark: #0f172a;
            --sidebar-width: 280px;
            --bg: #f8fafc;
        }

        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; display: flex; color: #1e293b; }

        /* --- SIDEBAR --- */
        .sidebar { 
            width: var(--sidebar-width); 
            background: var(--dark); 
            color: white; 
            min-height: 100vh; 
            padding: 30px 20px; 
            position: fixed;
        }

        .logo-container { text-align: center; margin-bottom: 30px; border-bottom: 1px solid #334155; padding-bottom: 20px; }
        .logo-container img { width: 70px; height: auto; border-radius: 10px; }

        .sidebar nav a { 
            display: flex; align-items: center; gap: 12px; color: #94a3b8; 
            text-decoration: none; padding: 14px 18px; border-radius: 12px; 
            margin-bottom: 8px; transition: all 0.3s;
        }

        .sidebar nav a:hover { background: #1e293b; color: white; transform: translateX(5px); }
        .active { background: var(--primary) !important; color: white !important; }

        /* --- CONTENIDO --- */
        .main-content { flex: 1; margin-left: var(--sidebar-width); padding: 40px; }

        .help-card { 
            background: white; padding: 40px; border-radius: 24px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.02); border-bottom: 6px solid var(--primary);
        }

        .guide-section { margin-bottom: 40px; }
        .guide-section h3 { color: var(--primary); border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; display: flex; align-items: center; gap: 10px; }
        
        .step { background: #f8fafc; padding: 20px; border-radius: 15px; margin-bottom: 15px; border: 1px solid #e2e8f0; }
        .step b { color: var(--dark); display: block; margin-bottom: 5px; }
        .step p { margin: 0; font-size: 0.95rem; color: #64748b; }

    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo-container">
        <img src="img/logo.png" alt="Logo Liceo Silva">
        <h2 style="font-size: 1.2rem; margin-top:10px;">Liceo Silva</h2>
    </div>
    <nav>
        <a href="dashboard_admin.php"><span>🏠</span> Inicio</a>
        <a href="alumnos.php"><span>👨‍🎓</span> Alumnos</a>
        <a href="profesores.php"><span>👨‍🏫</span> Profesores</a>
        <a href="materias.php"><span>📚</span> Materias</a>
        <a href="ayuda.php" class="active"><span>❓</span> Ayuda / Manual</a>
        <div style="margin-top: 50px;">
            <a href="auth/logout.php" style="color: #fda4af;"><span>🚪</span> Cerrar Sesión</a>
        </div>
    </nav>
</div>

<div class="main-content">
    <div class="help-card">
        <h1>📖 Manual de Usuario</h1>
        <p>Bienvenido al centro de soporte. Aquí encontrarás cómo utilizar cada módulo del sistema.</p>

        <?php if($rol == 'admin'): ?>
        <div class="guide-section">
            <h3>🛡️ Gestión de Administrador</h3>
            <div class="step">
                <b>1. Control de Alumnos:</b>
                <p>En el módulo de Alumnos puede registrar nuevos estudiantes y sus respectivos representantes. También puede editar datos existentes si hubo un error en la inscripción.</p>
            </div>
            <div class="step">
                <b>2. Registro de Profesores:</b>
                <p>Debe crear la cuenta del profesor antes de intentar asignarle una materia. Asegúrese de que el usuario sea único.</p>
            </div>
            <div class="step">
                <b>3. Asignación de Materias:</b>
                <p>En el módulo "Materias", haga clic en el icono de enlace 🔗 para vincular un docente a una asignatura específica.</p>
            </div>
        </div>
        <?php endif; ?>

        <div class="guide-section">
            <h3>👨‍🏫 Panel del Docente</h3>
            <div class="step">
                <b>1. Visualización de Cargas:</b>
                <p>Al iniciar sesión, verá las materias que el administrador le ha asignado. Si no ve alguna, contacte a dirección.</p>
            </div>
            <div class="step">
                <b>2. Control de Notas:</b>
                <p>Dentro de cada materia podrá ver la lista de sus alumnos. Introduzca las calificaciones y pulse "Guardar" para registrar el progreso.</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>