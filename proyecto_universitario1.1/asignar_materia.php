<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}
require_once('config/db.php');

// 1. Obtener el ID de la materia desde la URL
if (!isset($_GET['id'])) {
    header("Location: materias.php");
    exit();
}
$id_materia = mysqli_real_escape_string($conexion, $_GET['id']);

// 2. Consultar los datos de esa materia
$res_materia = mysqli_query($conexion, "SELECT * FROM materias WHERE id = '$id_materia'");
$materia = mysqli_fetch_assoc($res_materia);

// 3. Consultar todos los profesores
$res_profesores = mysqli_query($conexion, "SELECT id, nombres, apellidos FROM profesores ORDER BY apellidos ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Profesor | Liceo Silva</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { 
            --primary: #0891b2; 
            --bg: #f1f5f9; 
            --text: #1e293b;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background: var(--bg); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
            /* Fondo con sutil gradiente para que resalte la tarjeta */
            background: radial-gradient(circle at top right, #e2f8ff 0%, #f1f5f9 100%);
        }

        /* --- TARJETA ESTILO "MODAL" --- */
        .card { 
            background: white; 
            padding: 40px; 
            border-radius: 28px; 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); 
            width: 90%; 
            max-width: 420px; 
            border-bottom: 8px solid var(--primary); /* El borde diferenciador que pediste */
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .icon-box {
            width: 60px; height: 60px; background: #ecfeff; color: var(--primary);
            border-radius: 18px; display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; margin: 0 auto 20px auto;
        }

        h2 { color: var(--text); text-align: center; margin: 0 0 10px 0; font-weight: 700; letter-spacing: -0.5px; }
        p.subtitle { text-align: center; color: #64748b; font-size: 0.9rem; margin-bottom: 30px; }

        /* --- INFO BOX --- */
        .info-materia { 
            background: #f8fafc; 
            padding: 18px; 
            border-radius: 16px; 
            margin-bottom: 25px; 
            border: 1px dashed #cbd5e1;
        }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 0.9rem; }
        .info-label { color: #64748b; font-weight: 500; }
        .info-value { color: var(--text); font-weight: 700; }

        /* --- FORMULARIO --- */
        label { display: block; margin-bottom: 10px; font-weight: 600; color: var(--text); font-size: 0.85rem; }
        
        select { 
            width: 100%; 
            padding: 14px; 
            border: 2px solid #e2e8f0; 
            border-radius: 14px; 
            margin-bottom: 25px; 
            font-size: 1rem; 
            background: #fff; 
            outline: none;
            transition: all 0.3s;
            cursor: pointer;
            color: var(--text);
        }
        
        select:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(8, 145, 178, 0.1); }

        .btn-save { 
            width: 100%; 
            padding: 16px; 
            background: var(--primary); 
            color: white; 
            border: none; 
            border-radius: 14px; 
            font-weight: 700; 
            font-size: 1rem;
            cursor: pointer; 
            transition: all 0.3s; 
            box-shadow: 0 10px 15px -3px rgba(8, 145, 178, 0.3);
        }
        
        .btn-save:hover { background: #0e7490; transform: translateY(-2px); box-shadow: 0 20px 25px -5px rgba(8, 145, 178, 0.4); }

        .btn-cancel { 
            display: block; 
            text-align: center; 
            margin-top: 20px; 
            color: #94a3b8; 
            text-decoration: none; 
            font-size: 0.9rem; 
            font-weight: 500;
            transition: 0.2s;
        }
        .btn-cancel:hover { color: #ef4444; }

    </style>
</head>
<body>

<div class="card">
    <div class="icon-box">🔗</div>
    <h2>Vincular Docente</h2>
    <p class="subtitle">Actualice el profesor responsable de impartir esta materia.</p>
    
    <div class="info-materia">
        <div class="info-row">
            <span class="info-label">Asignatura:</span>
            <span class="info-value"><?php echo $materia['nombre']; ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Año Académico:</span>
            <span class="info-value"><?php echo $materia['año']; ?>° Año</span>
        </div>
    </div>

    <form action="auth/guardar_asignacion.php" method="POST">
        <input type="hidden" name="id_materia" value="<?php echo $id_materia; ?>">

        <label for="id_profesor">Profesor Asignado</label>
        <select name="id_profesor" id="id_profesor" required>
            <option value="">-- Seleccionar docente --</option>
            <?php while($p = mysqli_fetch_assoc($res_profesores)): ?>
                <option value="<?php echo $p['id']; ?>" <?php echo ($materia['id_profesor'] == $p['id']) ? 'selected' : ''; ?>>
                    <?php echo $p['apellidos'] . ", " . $p['nombres']; ?>
                </option>
            <?php endwhile; ?>
            <option value="NULL" style="color: #ef4444; font-weight: bold;">❌ Dejar sin profesor asignado</option>
        </select>

        <button type="submit" class="btn-save">Actualizar Materia</button>
        <a href="materias.php" class="btn-cancel">Cancelar y salir</a>
    </form>
</div>

</body>
</html>