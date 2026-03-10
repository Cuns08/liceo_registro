<?php
session_start();
require_once('config/db.php');

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'profesor') {
    header("Location: index.php");
    exit();
}

// Lógica de búsqueda
$busqueda = "";
$resultados = [];

if (isset($_GET['query']) && !empty(trim($_GET['query']))) {
    $busqueda = mysqli_real_escape_string($conexion, $_GET['query']);
    // Buscamos por cédula, nombre o apellido
    $sql = "SELECT * FROM alumnos WHERE cedula LIKE '%$busqueda%' OR nombres LIKE '%$busqueda%' OR apellidos LIKE '%$busqueda%' LIMIT 10";
    $res = mysqli_query($conexion, $sql);
    while ($fila = mysqli_fetch_assoc($res)) {
        $resultados[] = $fila;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscar Alumno - Liceo Silva</title>
    <style>
        :root { 
            --prof-color: #7c3aed; --bg: #f3f4f6; --dark: #1e293b; 
            --sidebar-width: 260px; --sidebar-collapsed: 85px;
        }

        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; display: flex; }

        /* --- REUTILIZAMOS SIDEBAR --- */
        .sidebar { width: var(--sidebar-width); background: var(--dark); color: white; height: 100vh; padding: 20px; box-sizing: border-box; transition: all 0.4s; position: fixed; left: 0; top: 0; z-index: 1000; display: flex; flex-direction: column; overflow: hidden; }
        .sidebar.mini { width: var(--sidebar-collapsed); padding: 20px 10px; }
        .sidebar-logo { display: flex; align-items: center; gap: 15px; padding: 10px; margin-bottom: 30px; border-bottom: 1px solid #334155; }
        .sidebar-logo img { width: 45px; min-width: 45px; height: 45px; }
        .sidebar.mini h2, .sidebar.mini nav a label { opacity: 0; pointer-events: none; width: 0; }
        .sidebar nav a { display: flex; align-items: center; color: #cbd5e0; text-decoration: none; padding: 15px; border-radius: 12px; margin-bottom: 8px; transition: 0.3s; white-space: nowrap; }
        .sidebar nav a:hover { background: #334155; color: white; }
        .sidebar nav a .icon { font-size: 20px; min-width: 40px; display: flex; justify-content: center; }

        /* --- CONTENIDO BUSCADOR --- */
        .main { flex: 1; margin-left: var(--sidebar-width); padding: 40px; transition: 0.4s; }
        .main.full { margin-left: var(--sidebar-collapsed); }

        .search-container { max-width: 800px; margin: auto; }

        /* Cuadro de búsqueda destacado */
        .search-box { 
            background: white; padding: 30px; border-radius: 25px; 
            border: 3px solid var(--prof-color); 
            box-shadow: 0 10px 25px rgba(124, 58, 237, 0.1);
            margin-bottom: 40px;
        }

        .input-group { display: flex; gap: 10px; }
        .input-search { 
            flex: 1; padding: 15px 20px; border-radius: 15px; 
            border: 2px solid #e2e8f0; font-size: 1rem; outline: none; transition: 0.3s;
        }
        .input-search:focus { border-color: var(--prof-color); box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1); }

        .btn-search { 
            background: var(--prof-color); color: white; border: none; 
            padding: 0 25px; border-radius: 15px; cursor: pointer; font-weight: bold;
        }

        /* Tarjetas de resultados */
        .result-card { 
            background: white; padding: 20px; border-radius: 20px; 
            border: 2px solid #e2e8f0; margin-bottom: 15px;
            display: flex; justify-content: space-between; align-items: center;
            transition: 0.3s;
        }
        .result-card:hover { border-color: var(--prof-color); transform: scale(1.01); }

        .info-alumno b { font-size: 1.1rem; color: var(--dark); }
        .info-alumno p { margin: 5px 0 0; color: #64748b; font-size: 0.9rem; }

        .btn-perfil { 
            text-decoration: none; background: #f5f3ff; color: var(--prof-color); 
            padding: 10px 20px; border-radius: 12px; font-weight: 800; font-size: 0.8rem;
            border: 2px solid var(--prof-color);
        }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <img src="img/logo.png" alt="Logo"> 
        <h2>Liceo Silva</h2>
    </div>
    <nav>
        <a href="dashboard_profesor.php"><span class="icon">📚</span><label>Mis Materias</label></a>
        <a href="buscar_alumno.php" style="background: #334155; color: white;"><span class="icon">🔍</span><label>Buscar Alumno</label></a>
        <a href="perfil_profesor.php"><span class="icon">👤</span><label>Mi Perfil</label></a>
        <div style="margin-top: auto; padding-top: 50px;">
            <a href="auth/logout.php" style="color: #f87171;"><span class="icon">🚪</span><label>Cerrar Sesión</label></a>
        </div>
    </nav>
</div>

<div class="main" id="main-content">
    <div class="search-container">
        <h1 style="letter-spacing: -1px; color: var(--dark);">🔍 Buscador de Estudiantes</h1>
        <p style="color: #64748b; margin-bottom: 30px;">Ingresa la cédula o el nombre completo del alumno para ver su historial.</p>

        <div class="search-box">
            <form method="GET" action="buscar_alumno.php" class="input-group">
                <input type="text" name="query" class="input-search" placeholder="Ej: 28.123.456 o Pérez..." value="<?php echo $busqueda; ?>" autofocus>
                <button type="submit" class="btn-search">Buscar</button>
            </form>
        </div>

        <div class="results">
            <?php if (!empty($resultados)): ?>
                <?php foreach ($resultados as $alu): ?>
                    <div class="result-card">
                        <div class="info-alumno">
                            <b><?php echo $alu['apellidos'] . ", " . $alu['nombres']; ?></b>
                            <p>C.I: <?php echo $alu['cedula']; ?> | Año: <?php echo $alu['año']; ?>° Año</p>
                        </div>
                        <a href="perfil_estudiante_completo.php?id=<?php echo $alu['id']; ?>" class="btn-perfil">VER EXPEDIENTE</a>
                    </div>
                <?php endforeach; ?>
            <?php elseif (isset($_GET['query'])): ?>
                <div style="text-align: center; padding: 40px; color: #94a3b8;">
                    <p>No se encontraron alumnos que coincidan con "<b><?php echo htmlspecialchars($busqueda); ?></b>"</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="js/sidebar.js"></script>
</body>
</html>