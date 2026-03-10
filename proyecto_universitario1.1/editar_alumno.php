<?php
session_start();
require_once('config/db.php');

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) { header("Location: alumnos.php"); exit(); }

$id_alumno = mysqli_real_escape_string($conexion, $_GET['id']);

// JOIN para traer datos del alumno y su representante asignado
$query = "SELECT a.*, r.nombres_rep, r.cedula_rep, r.telefono_rep, r.direccion_rep 
          FROM alumnos a 
          INNER JOIN representantes r ON a.id_representante = r.id 
          WHERE a.id = '$id_alumno'";
$res = mysqli_query($conexion, $query);
$alu = mysqli_fetch_assoc($res);

if (!$alu) { die("Error: Estudiante no encontrado."); }

$admin_name = $_SESSION['user'] ?? $_SESSION['usuario'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Estudiante | Liceo Silva</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { 
            --primary: #1e40af; 
            --secondary: #10b981; 
            --bg: #f8fafc; 
            --text: #1e293b;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg); 
            margin: 0; 
            padding: 40px; 
            display: flex; 
            justify-content: center;
        }

        .container { 
            background: white; 
            padding: 40px; 
            border-radius: 24px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            max-width: 900px; 
            width: 100%; 
            border-bottom: 8px solid var(--primary); /* Estilo unificado */
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 1px solid #f1f5f9; padding-bottom: 20px; }
        
        .btn-back { text-decoration: none; color: #64748b; font-weight: 600; font-size: 0.9rem; transition: 0.3s; }
        .btn-back:hover { color: var(--primary); transform: translateX(-5px); }

        h1 { font-size: 1.5rem; color: var(--text); margin: 0; }

        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }

        section { 
            background: #fff;
            padding: 20px; 
            border: 1px solid #e2e8f0; 
            border-radius: 16px; 
            transition: 0.3s;
        }

        section h3 { margin-top: 0; margin-bottom: 20px; font-size: 1.1rem; display: flex; align-items: center; gap: 10px; }

        .input-group { margin-bottom: 15px; }

        label { display: block; margin-bottom: 6px; font-weight: 600; color: #64748b; font-size: 0.8rem; text-transform: uppercase; }

        input, select, textarea { 
            width: 100%; 
            padding: 12px; 
            border: 2px solid #f1f5f9; 
            border-radius: 10px; 
            box-sizing: border-box;
            font-family: inherit;
            font-size: 0.95rem;
            transition: 0.3s;
            outline: none;
        }

        input:focus, select:focus, textarea:focus { border-color: #cbd5e1; background: #fafafa; }

        .btn-submit { 
            grid-column: span 2; 
            padding: 16px; 
            background: var(--primary); 
            color: white; 
            border: none; 
            border-radius: 12px; 
            font-weight: bold; 
            font-size: 1rem;
            cursor: pointer; 
            transition: 0.3s; 
            margin-top: 10px;
            box-shadow: 0 4px 6px -1px rgba(30, 64, 175, 0.2);
        }

        .btn-submit:hover { background: #1e3a8a; transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(30, 64, 175, 0.3); }

        .badge-id { font-family: monospace; background: #eff6ff; color: var(--primary); padding: 2px 8px; border-radius: 5px; font-size: 0.8rem; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <div>
            <a href="alumnos.php" class="btn-back">← Volver al listado</a>
            <h1>Editar Registro Escolar</h1>
        </div>
        <span class="badge-id">ID Estudiante: #<?php echo $alu['id']; ?></span>
    </header>

    <form action="auth/actualizar_alumno.php" method="POST" class="grid">
        <input type="hidden" name="id_alumno" value="<?php echo $alu['id']; ?>">
        <input type="hidden" name="id_rep" value="<?php echo $alu['id_representante']; ?>">

        <section style="border-top: 4px solid var(--primary);">
            <h3 style="color:var(--primary)"><span>👨‍🎓</span> Datos del Estudiante</h3>
            
            <div class="input-group">
                <label>Cédula Escolar / Identidad</label>
                <input type="text" name="cedula" value="<?php echo $alu['cedula']; ?>" required placeholder="V-00000000">
            </div>

            <div class="input-group">
                <label>Nombres</label>
                <input type="text" name="nombres" value="<?php echo $alu['nombres']; ?>" required>
            </div>
            
            <div class="input-group">
                <label>Apellidos</label>
                <input type="text" name="apellidos" value="<?php echo $alu['apellidos']; ?>" required>
            </div>
            
            <div class="input-group">
                <label>Año Escolar</label>
                <select name="año">
                    <option value="1ero" <?php if($alu['año'] == '1ero') echo 'selected'; ?>>1er Año</option>
                    <option value="2do" <?php if($alu['año'] == '2do') echo 'selected'; ?>>2do Año</option>
                    <option value="3ero" <?php if($alu['año'] == '3ero') echo 'selected'; ?>>3er Año</option>
                    <option value="4to" <?php if($alu['año'] == '4to') echo 'selected'; ?>>4to Año</option>
                    <option value="5to" <?php if($alu['año'] == '5to') echo 'selected'; ?>>5to Año</option>
                </select>
            </div>
        </section>

        <section style="border-top: 4px solid var(--secondary);">
            <h3 style="color:var(--secondary)"><span>👤</span> Datos del Representante</h3>
            
            <div class="input-group">
                <label>Nombre Completo</label>
                <input type="text" name="rep_nombres" value="<?php echo $alu['nombres_rep']; ?>" required>
            </div>
            
            <div class="input-group">
                <label>Teléfono de Contacto</label>
                <input type="text" name="rep_telefono" value="<?php echo $alu['telefono_rep']; ?>" required>
            </div>
            
            <div class="input-group">
                <label>Dirección de Habitación</label>
                <textarea name="rep_direccion" rows="5" required><?php echo $alu['direccion_rep']; ?></textarea>
            </div>
        </section>

        <button type="submit" class="btn-submit">💾 Guardar Cambios en el Expediente</button>
    </form>
</div>

</body>
</html>