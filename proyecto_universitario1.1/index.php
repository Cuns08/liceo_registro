<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liceo Luisa del Valle Silva - Acceso</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="main-container">
    <section class="panel schedule-panel">
        <h2>Horarios</h2>
        <p>Consulta la planificación de 1er a 3er año.</p>
        <div style="margin-top: 20px; text-align: left; font-size: 0.9rem;">
            <b>Año | Sección</b><br>
            1ero | U<br>
            2do  | U<br>
            3ero | U
        </div>
    </section>

    <section class="panel login-panel">
        <img src="img/logo.png" alt="Logo Liceo" class="login-logo">
        
        <h2>Iniciar Sesión</h2>
        <p style="font-size: 0.8rem; margin-bottom: 20px;">Bienvenido al Sistema Escolar</p>

        <form action="auth/login_process.php" method="POST" style="width: 100%; max-width: 300px;">
            <div class="input-group">
                <label for="cedula" style="display:block; text-align:left; font-size: 0.8rem;">Usuario (Cédula)</label>
                <input type="text" id="cedula" name="cedula" placeholder="Ej: 12345678" required>
            </div>
            
            <div class="input-group" style="margin-top: 15px;">
                <label for="password" style="display:block; text-align:left; font-size: 0.8rem;">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-login">Ingresar al Sistema</button>
        </form>

        <?php if(isset($_GET['error'])): ?>
            <p style="color: #e11d48; font-size: 0.8rem; margin-top: 15px; font-weight: bold;">
                ⚠️ Datos incorrectos. Intente de nuevo.
            </p>
        <?php endif; ?>
    </section>

    <section class="panel info-panel">
        <h2>Conócenos</h2>
        <h4>Nuestra Historia</h4>
        <p style="font-size: 0.9rem; line-height: 1.4;">
            El Instituto Luisa del Valle Silva, fundado con el ideal de formar ciudadanos integrales...
        </p>
        <p><i>"Educación y Valores para el futuro"</i></p>
    </section>
</div>

<footer class="main-footer">
    <p>&copy; 2026 Instituto Luisa del Valle Silva. Educación de Calidad.</p>
</footer>

</body>
</html>