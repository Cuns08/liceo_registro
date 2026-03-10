<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}
require_once('config/db.php');

$res_alu = mysqli_query($conexion, "SELECT COUNT(*) as total FROM alumnos");
$total_alumnos = mysqli_fetch_assoc($res_alu)['total'];

$res_prof = mysqli_query($conexion, "SELECT COUNT(*) as total FROM usuarios WHERE rol_id = 2");
$total_profesores = mysqli_fetch_assoc($res_prof)['total'];

$total_secciones = 3; 

$nombre_admin = $_SESSION['user'] ?? $_SESSION['usuario'] ?? 'Administrador';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Liceo Silva</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e40af;
            --secondary: #10b981;
            --warning: #f59e0b;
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
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #334155;
        }

        .logo-container img {
            width: 80px;
            height: auto;
            margin-bottom: 10px;
        }

        .sidebar h2 { font-size: 1.2rem; margin: 0; letter-spacing: 1px; color: #f8fafc; text-transform: uppercase; }

        .sidebar nav { flex-grow: 1; margin-top: 20px; }

        .sidebar nav a { 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            color: #94a3b8; 
            text-decoration: none; 
            padding: 14px 18px; 
            border-radius: 12px; 
            margin-bottom: 8px; 
            transition: all 0.3s;
            font-weight: 500;
        }

        .sidebar nav a:hover { background: #1e293b; color: white; transform: translateX(5px); }
        .active { background: var(--primary) !important; color: white !important; box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3); }

        /* --- CINTILLO INSTITUCIONAL --- */
        .cintillo {
            background: linear-gradient(to right, #1e40af, #3b82f6, #60a5fa);
            height: 10px;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
        }

        /* --- CONTENIDO PRINCIPAL --- */
        .main-content { 
            flex: 1; 
            margin-left: var(--sidebar-width); 
            padding: 50px 40px; 
            position: relative;
            animation: fadeIn 0.6s ease-out; 
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        header { margin-bottom: 40px; margin-top: 20px; }
        header h1 { font-size: 2.2rem; margin: 0; letter-spacing: -1px; color: var(--dark); }

        /* --- GRID DE TARJETAS --- */
        .card-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 25px; }

        .card { 
            background: white; 
            padding: 25px; 
            border-radius: 24px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.02); 
            border-bottom: 6px solid #e2e8f0;
            transition: transform 0.3s;
        }
        
        .card:hover { transform: translateY(-5px); }
        .card h3 { margin: 0; color: #64748b; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; }
        .card .numero { font-size: 2.8rem; font-weight: 800; margin: 10px 0; color: var(--dark); }

        .card-blue { border-color: var(--primary); }
        .card-green { border-color: var(--secondary); }
        .card-orange { border-color: var(--warning); }

        .welcome-box {
            margin-top: 40px;
            background: white;
            padding: 30px;
            border-radius: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.02);
            border: 1px solid #f1f5f9;
        }

        .welcome-icon { font-size: 2.5rem; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo-container">
        <img src="img/logo.png" alt="Liceo Silva Logo">
        <h2>Liceo Silva</h2>
    </div>

    <nav>
        <a href="dashboard_admin.php" class="active"><span>🏠</span> Inicio</a>
        <a href="alumnos.php"><span>👨‍🎓</span> Alumnos</a>
        <a href="profesores.php"><span>👨‍🏫</span> Profesores</a>
        <a href="materias.php"><span>📚</span> Materias</a>
        <a href="ayuda.php"><span>❓</span> Ayuda / Manual</a>
        
        <div style="margin-top: 50px;">
            <a href="auth/logout.php" style="color: #fda4af;"><span>🚪</span> Cerrar Sesión</a>
        </div>
    </nav>
</div>

<div class="main-content">
    <div class="cintillo"></div>

    <header>
        <h1>Panel de Control</h1>
        <p style="color: #64748b;">Resumen de actividad para <b><?php echo $nombre_admin; ?></b></p>
    </header>

    <div class="card-grid">
        <div class="card card-blue">
            <h3>Estudiantes</h3>
            <p class="numero"><?php echo $total_alumnos; ?></p>
            <span style="color: var(--primary); font-size: 0.85rem; font-weight: 600;">Expedientes registrados</span>
        </div>
        <div class="card card-green">
            <h3>Profesores</h3>
            <p class="numero"><?php echo $total_profesores; ?></p>
            <span style="color: var(--secondary); font-size: 0.85rem; font-weight: 600;">Personal con acceso</span>
        </div>
        <div class="card card-orange">
            <h3>Secciones</h3>
            <p class="numero"><?php echo $total_secciones; ?></p>
            <span style="color: var(--warning); font-size: 0.85rem; font-weight: 600;">Grupos académicos</span>
        </div>
    </div>

    <div class="welcome-box">
        <div class="welcome-icon">🚀</div>
        <div>
            <h2 style="margin:0; font-size: 1.2rem;">Acceso Rápido</h2>
            <p style="margin:5px 0 0; color: #64748b;">Seleccione una opción del menú lateral para gestionar la institución.</p>
        </div>
    </div>
</div>

</body>
</html>