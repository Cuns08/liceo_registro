<?php
session_start();
// Solo el admin puede registrar nuevos profesores
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}
require_once('config/db.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Profesor - Liceo Silva</title>
    <style>
        :root { --prof-color: #7c3aed; --bg: #f8fafc; --input-border: #cbd5e0; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 500px; border-top: 5px solid var(--prof-color); animation: slideUp 0.4s ease; }
        
        .header-form { margin-bottom: 25px; }
        .back-link { text-decoration: none; color: var(--prof-color); font-size: 14px; font-weight: 600; }
        h2 { margin: 10px 0 0; color: #1e293b; }

        .input-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #64748b; margin-bottom: 6px; }
        input { width: 100%; padding: 12px; border: 1px solid var(--input-border); border-radius: 10px; box-sizing: border-box; font-size: 15px; transition: 0.3s; }
        input:focus { outline: none; border-color: var(--prof-color); box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1); }
        
        .btn-save { width: 100%; padding: 15px; background: var(--prof-color); color: white; border: none; border-radius: 10px; font-weight: bold; font-size: 16px; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-save:hover { background: #6d28d9; transform: translateY(-1px); }

        .alerta { background: #dcfce7; color: #15803d; padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center; border: 1px solid #86efac; font-size: 14px; }
        
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="card">
    <div class="header-form">
        <a href="profesores.php" class="back-link">← Volver a la lista</a>
        <h2>Nuevo Personal Docente</h2>
    </div>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div class="alerta">
            <strong>✔ ¡Éxito!</strong> El profesor ha sido registrado. Ya puedes asignarle materias.
        </div>
    <?php endif; ?>

    <form action="auth/registrar_profesor.php" method="POST">
        <div class="input-group">
            <label>Nombres</label>
            <input type="text" name="nombres" required placeholder="Ej: Carlos Eduardo">
        </div>

        <div class="input-group">
            <label>Apellidos</label>
            <input type="text" name="apellidos" required placeholder="Ej: Rodríguez">
        </div>

        <div class="input-group">
            <label>Cédula de Identidad</label>
            <input type="text" name="cedula" required placeholder="V-00000000">
            <small style="color: #94a3b8; font-size: 11px;">(Será su usuario y contraseña inicial)</small>
        </div>

        <div class="input-group">
            <label>Especialidad / Título</label>
            <input type="text" name="especialidad" placeholder="Ej: Lic. en Educación mención Física">
        </div>

        <div class="input-group">
            <label>Teléfono de Contacto</label>
            <input type="text" name="telefono" placeholder="04XX-XXXXXXX">
        </div>

        <button type="submit" class="btn-save">Registrar Docente</button>
    </form>
</div>

</body>
</html>