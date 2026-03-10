<?php
session_start();
require_once('config/db.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Inscripción - Liceo Silva</title>
    <style>
        :root { --alumno-color: #1e40af; --rep-color: #10b981; --bg: #f1f5f9; }
        body { font-family: 'Segoe UI', sans-serif; background-color: var(--bg); margin: 0; padding: 40px; display: flex; justify-content: center; }
        .form-container { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); max-width: 900px; width: 100%; animation: fadeIn 0.5s ease; }
        header { margin-bottom: 30px; }
        .back-link { text-decoration: none; color: var(--alumno-color); font-weight: 600; font-size: 14px; }
        h1 { margin: 10px 0 0; color: #1e293b; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        section { padding: 20px; border-radius: 12px; border: 2px solid #e2e8f0; }
        .sec-alumno { border-color: var(--alumno-color); }
        .sec-rep { border-color: var(--rep-color); }
        h3 { margin-top: 0; margin-bottom: 20px; }
        .title-alumno { color: var(--alumno-color); }
        .title-rep { color: var(--rep-color); }
        .input-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: #64748b; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #cbd5e0; border-radius: 8px; box-sizing: border-box; }
        .btn-submit { grid-column: span 2; background: var(--alumno-color); color: white; padding: 15px; border: none; border-radius: 10px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 20px; }
        
        .alerta { padding: 15px; border-radius: 10px; margin: 20px 0; border: 1px solid; font-size: 14px; text-align: center; }
        .alerta-exito { background: #dcfce7; color: #15803d; border-color: #86efac; }
        .alerta-error { background: #fee2e2; color: #b91c1c; border-color: #f87171; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="form-container">
    <header>
        <a href="alumnos.php" class="back-link">← Volver a la lista</a>
        <h1>Formulario de Inscripción</h1>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="alerta alerta-exito">
                <strong>¡Registro Exitoso!</strong> El estudiante ha sido inscrito correctamente.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'duplicado'): ?>
            <div class="alerta alerta-error">
                <strong>¡Error!</strong> La cédula <b><?php echo htmlspecialchars($_GET['cedula']); ?></b> ya existe en el sistema.
            </div>
        <?php endif; ?>
    </header>

    <form action="auth/registrar_alumno.php" method="POST" class="form-grid">
        <section class="sec-alumno">
            <h3 class="title-alumno">Datos del Estudiante</h3>
            <div class="input-group">
                <label>Nombres</label>
                <input type="text" name="alu_nombres" required placeholder="Ej: Juan José">
            </div>
            <div class="input-group">
                <label>Apellidos</label>
                <input type="text" name="alu_apellidos" required placeholder="Ej: Pérez García">
            </div>
            <div class="input-group">
                <label>Cédula</label>
                <input type="text" name="alu_cedula" required placeholder="Cédula del alumno">
            </div>
            <div style="display:flex; gap:10px;">
                <div class="input-group" style="flex:1;">
                    <label>Año Escolar</label>
                    <select name="alu_año">
                        <option value="1ero">1er Año U</option>
                        <option value="2do">2do Año U</option>
                        <option value="3ero">3er Año U</option>
                    </select>
                </div>
                <div class="input-group" style="flex:1;">
                    <label>Sexo</label>
                    <select name="alu_sexo">
                        <option value="M">Masculino</option>
                        <option value="F">Femenino</option>
                    </select>
                </div>
            </div>
        </section>

        <section class="sec-rep">
            <h3 class="title-rep">Datos del Representante</h3>
            <div class="input-group">
                <label>Nombre Completo</label>
                <input type="text" name="rep_nombres" required placeholder="Nombre del representante">
            </div>
            <div class="input-group">
                <label>Cédula</label>
                <input type="text" name="rep_cedula" required placeholder="Cédula">
            </div>
            <div class="input-group">
                <label>Teléfono</label>
                <input type="text" name="rep_telefono" required placeholder="Número de contacto">
            </div>
            <div class="input-group">
                <label>Dirección de Habitación</label>
                <textarea name="rep_direccion" rows="3" placeholder="Dirección exacta del domicilio"></textarea>
            </div>
        </section>

        <button type="submit" class="btn-submit">Finalizar Registro e Inscribir</button>
    </form>
</div>

</body>
</html>