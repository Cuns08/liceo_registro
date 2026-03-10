<?php
session_start();
require_once('config/db.php');

// Seguridad: Solo Admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php"); exit();
}

// Lógica para guardar noticia nueva
if(isset($_POST['publicar'])){
    $tit = mysqli_real_escape_string($conexion, $_POST['titulo']);
    $con = mysqli_real_escape_string($conexion, $_POST['contenido']);
    $cat = $_POST['categoria'];
    mysqli_query($conexion, "INSERT INTO noticias (titulo, contenido, categoria) VALUES ('$tit', '$con', '$cat')");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Liceo Silva</title>
    <style>
        :root { --admin-color: #ef4444; --dark: #1e293b; --bg: #f1f5f9; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; display: flex; }
        .sidebar { width: 260px; background: var(--dark); color: white; height: 100vh; padding: 20px; position: fixed; }
        .main { flex: 1; margin-left: 260px; padding: 40px; }
        
        .form-card { background: white; padding: 30px; border-radius: 20px; border-left: 8px solid var(--admin-color); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        input, textarea, select { width: 100%; padding: 12px; margin: 10px 0; border-radius: 10px; border: 1px solid #ddd; box-sizing: border-box; }
        .btn-pub { background: var(--admin-color); color: white; border: none; padding: 15px; border-radius: 10px; cursor: pointer; font-weight: bold; width: 100%; }
        
        .noticia-preview { background: #fff; padding: 15px; border-radius: 10px; margin-top: 10px; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Liceo</h2>
    <hr>
    <nav>
        <p>GESTIÓN</p>
        <a href="admin_noticias.php" style="color:white; text-decoration:none;">📢 Noticias y Colegio</a><br><br>
        <a href="inscripciones.php" style="color:#94a3b8; text-decoration:none;">👨‍🎓 Inscribir Alumnos</a><br><br>
        <a href="auth/logout.php" style="color:#fb7185; text-decoration:none;">🚪 Cerrar Sesión</a>
    </nav>
</div>

<div class="main">
    <h1>📢 Gestión de Cartelera Informativa</h1>
    
    <div class="form-card">
        <h3>Publicar Nueva Noticia o Evento</h3>
        <form method="POST">
            <input type="text" name="titulo" placeholder="Título de la noticia (Ej: Feria de Ciencias 2024)" required>
            <select name="categoria">
                <option value="Noticia">Noticia General</option>
                <option value="Evento">Evento Escolar</option>
                <option value="Urgente">Aviso Urgente</option>
            </select>
            <textarea name="contenido" rows="4" placeholder="Escribe los detalles aquí..." required></textarea>
            <button type="submit" name="publicar" class="btn-pub">PUBLICAR EN EL PANEL DE ALUMNOS</button>
        </form>
    </div>

    <h2 style="margin-top:40px;">Últimas Publicaciones</h2>
    <?php
    $res = mysqli_query($conexion, "SELECT * FROM noticias ORDER BY fecha_publicacion DESC LIMIT 5");
    while($n = mysqli_fetch_assoc($res)):
    ?>
    <div class="noticia-preview">
        <b>[<?=$n['categoria']?>] <?=$n['titulo']?></b>
        <p style="font-size: 0.9rem; color: #64748b;"><?=$n['contenido']?></p>
        <small>Publicado el: <?=date('d/m/Y', strtotime($n['fecha_publicacion']))?></small>
    </div>
    <?php endwhile; ?>
</div>

</body>
</html>