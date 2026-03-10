<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}
require_once('config/db.php');

$query = "SELECT a.*, r.nombres_rep 
          FROM alumnos a 
          INNER JOIN representantes r ON a.id_representante = r.id 
          ORDER BY a.año ASC, a.apellidos ASC";
$res = mysqli_query($conexion, $query);

$admin_name = $_SESSION['user'] ?? $_SESSION['usuario'] ?? 'Administrador';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Alumnos - Liceo Silva</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { 
            --primary: #1e40af; 
            --accent: #3b82f6; 
            --bg: #f8fafc; 
            --dark: #0f172a; 
            --sidebar-width: 280px;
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
            z-index: 100; /* Asegura que el sidebar esté arriba */
            box-sizing: border-box;
        }
        .logo-container { text-align: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #334155; }
        .logo-container img { width: 70px; height: auto; margin-bottom: 10px; }
        .sidebar h2 { font-size: 1.1rem; margin: 0; text-transform: uppercase; color: #f8fafc; }
        
        .sidebar nav a { display: flex; align-items: center; gap: 12px; color: #94a3b8; text-decoration: none; padding: 14px 18px; border-radius: 12px; margin-bottom: 8px; transition: 0.3s; }
        .sidebar nav a:hover { background: #1e293b; color: white; transform: translateX(5px); }
        .active { background: var(--primary) !important; color: white !important; }

        /* --- CINTILLO (AJUSTADO) --- */
        .cintillo { 
            background: linear-gradient(to right, #1e40af, #3b82f6); 
            height: 8px; 
            position: fixed; /* Cambiado a fixed para que se mantenga arriba al hacer scroll */
            top: 0; 
            left: var(--sidebar-width); /* Empieza después del sidebar */
            right: 0; /* Se extiende hasta el final */
            z-index: 90;
        }

        /* --- CONTENIDO --- */
        .main-content { 
            flex: 1; 
            margin-left: var(--sidebar-width); 
            padding: 40px; 
            position: relative; 
            animation: fadeIn 0.6s ease-out; 
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; margin-top: 20px; }
        .btn-add { background: var(--primary); color: white; padding: 12px 20px; border-radius: 12px; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .btn-add:hover { background: var(--accent); transform: translateY(-2px); }

        /* --- TABLA --- */
        .table-card { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.02); border-bottom: 6px solid var(--primary); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: #64748b; font-size: 11px; text-transform: uppercase; border-bottom: 2px solid #f1f5f9; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; }
        
        .badge { padding: 5px 10px; border-radius: 6px; font-weight: 700; font-size: 11px; }
        .b-1 { background: #dbeafe; color: #1e40af; }
        .b-2 { background: #dcfce7; color: #15803d; }
        .b-3 { background: #fef3c7; color: #b45309; }
        
        .acciones a { text-decoration: none; margin-right: 8px; padding: 8px; border-radius: 8px; background: #f1f5f9; transition: 0.2s; display: inline-flex; }
        .acciones a:hover { background: #e2e8f0; transform: scale(1.1); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo-container">
            <img src="img/logo.png" alt="Logo">
            <h2>Liceo Silva</h2>
        </div>
        <nav>
            <a href="dashboard_admin.php"><span>🏠</span> Dashboard</a>
            <a href="alumnos.php" class="active"><span>👨‍🎓</span> Alumnos</a>
            <a href="profesores.php"><span>👨‍🏫</span> Profesores</a>
            <a href="materias.php"><span>📚</span> Materias</a>
            <a href="ayuda.php"><span>❓</span> Ayuda</a>
            <div style="margin-top: 50px;">
                <a href="auth/logout.php" style="color: #fda4af;"><span>🚪</span> Salir</a>
            </div>
        </nav>
    </div>

    <div class="cintillo"></div>

    <div class="main-content">
        <div class="header-flex">
            <div>
                <h1>Estudiantes Inscritos</h1>
                <p style="color: #64748b; margin:0;">Sesión activa: <b><?php echo $admin_name; ?></b></p>
            </div>
            <a href="registrar_estudiante.php" class="btn-add">+ Nuevo Alumno</a>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Estudiante</th>
                        <th>Año</th>
                        <th>Representante</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($res)): 
                        $anio = (int)$row['año'];
                        $clase = ($anio == 1) ? 'b-1' : (($anio == 2) ? 'b-2' : 'b-3');
                    ?>
                    <tr>
                        <td><b style="color: var(--primary);"><?php echo $row['cedula']; ?></b></td>
                        <td style="font-weight: 600;"><?php echo $row['apellidos'] . ", " . $row['nombres']; ?></td>
                        <td><span class="badge <?php echo $clase; ?>"><?php echo $row['año']; ?>° Año</span></td>
                        <td style="color: #64748b; font-size: 0.9rem;">👤 <?php echo $row['nombres_rep']; ?></td>
                        <td class="acciones">
                            <a href="perfil_estudiante_completo.php?id=<?php echo $row['id']; ?>" title="Ver Expediente">👁️</a>
                            <a href="editar_alumno.php?id=<?php echo $row['id']; ?>" title="Editar">✏️</a>
                            <a href="auth/eliminar_alumno.php?id=<?php echo $row['id']; ?>" style="color: #ef4444;" onclick="return confirm('¿Borrar alumno?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>