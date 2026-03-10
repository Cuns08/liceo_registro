<?php
session_start();
require_once('config/db.php'); 

// Seguridad: Solo Admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { 
    header("Location: index.php"); 
    exit(); 
}

// Contador de profes
$res_count = mysqli_query($conexion, "SELECT COUNT(*) as total FROM profesores");
$total = ($res_count) ? mysqli_fetch_assoc($res_count)['total'] : 0;

$nombre_admin = $_SESSION['user'] ?? $_SESSION['usuario'] ?? 'Administrador';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Profesores | Liceo Silva</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { 
            --primary-prof: #7c3aed; 
            --accent: #a78bfa;
            --bg: #f1f5f9; /* Fondo grisáceo para que resalten las sombras */
            --dark: #0f172a; 
            --danger: #ef4444;
            --sidebar-width: 260px;
            --white: #ffffff;
            /* MISMA SOMBRA REFORZADA DEL EXPEDIENTE */
            --shadow-notable: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 
                               0 4px 6px -2px rgba(0, 0, 0, 0.05),
                               0 20px 25px -5px rgba(0, 0, 0, 0.08);
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background: var(--bg); 
            margin: 0; 
            display: flex; 
            color: #1e293b;
            overflow-x: hidden;
        }
        
        /* --- SIDEBAR --- */
        .sidebar { 
            width: var(--sidebar-width); 
            background: var(--dark); 
            color: white; 
            min-height: 100vh; 
            padding: 30px 20px;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 100;
            box-sizing: border-box;
        }

        .sidebar h2 { 
            font-size: 1.5rem; 
            margin-bottom: 40px; 
            padding-left: 10px;
            border-left: 4px solid var(--primary-prof);
        }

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
        }

        .sidebar nav a:hover { background: #1e293b; color: white; transform: translateX(5px); }
        .active { background: var(--primary-prof) !important; color: white !important; box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3); }

        /* --- CONTENIDO PRINCIPAL --- */
        .main-content { 
            flex: 1; 
            margin-left: var(--sidebar-width); 
            padding: 40px; 
            position: relative;
            animation: fadeIn 0.6s ease-out;
        }

        /* CINTILLO SUPERIOR (ESTILO EXPEDIENTE) */
        .cintillo {
            background: linear-gradient(to right, var(--primary-prof), #a855f7);
            height: 6px;
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            z-index: 1000;
        }

        @keyframes fadeIn { 
            from { opacity: 0; transform: translateY(15px); } 
            to { opacity: 1; transform: translateY(0); } 
        }

        .header-flex { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 40px; 
            margin-top: 10px;
        }

        h1 { font-size: 2rem; margin: 0; letter-spacing: -1px; color: var(--dark); }

        .stats-tag { 
            font-size: 0.85rem; 
            color: #64748b; 
            background: white; 
            padding: 5px 15px; 
            border-radius: 20px; 
            border: 1px solid #e2e8f0; 
            display: inline-block;
            margin-top: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        /* --- DATA CARD CON SOMBRA REFORZADA --- */
        .data-card { 
            background: var(--white); 
            padding: 30px; 
            border-radius: 24px; 
            box-shadow: var(--shadow-notable); 
            border: 1px solid rgba(255, 255, 255, 0.8);
            transition: transform 0.3s ease;
        }

        .data-card:hover {
            transform: translateY(-5px);
        }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 18px; border-bottom: 2px solid #f1f5f9; color: #64748b; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 18px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f8fafc; }

        /* --- BOTONES --- */
        .btn-add { 
            background: var(--primary-prof); 
            color: white; 
            padding: 14px 24px; 
            border-radius: 14px; 
            text-decoration: none; 
            font-weight: bold; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 15px -3px rgba(124, 58, 237, 0.3);
            display: inline-block;
        }

        .btn-add:hover { 
            background: #6d28d9; 
            transform: translateY(-3px) scale(1.02); 
            box-shadow: 0 20px 25px -5px rgba(124, 58, 237, 0.4); 
        }

        .acciones a { 
            text-decoration: none; 
            margin-right: 8px; 
            padding: 10px;
            border-radius: 12px;
            transition: 0.2s;
            display: inline-flex;
            background: #f1f5f9;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .acciones a:hover { transform: scale(1.15); background: #e2e8f0; }

        .prof-initial {
            width: 36px; height: 36px; background: #ede9fe; color: var(--primary-prof);
            border-radius: 10px; display: inline-flex; align-items: center; justify-content: center;
            font-weight: bold; margin-right: 12px;
            box-shadow: inset 0 2px 4px rgba(124, 58, 237, 0.1);
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Liceo Silva</h2>
    <nav>
        <a href="dashboard_admin.php"><span>🏠</span> Dashboard</a>
        <a href="alumnos.php"><span>👨‍🎓</span> Alumnos</a>
        <a href="profesores.php" class="active"><span>👨‍🏫</span> Profesores</a>
        <a href="materias.php"><span>📚</span> Materias</a>
        <div style="margin-top: 50px;">
            <a href="auth/logout.php" style="color: #fda4af;"><span>🚪</span> Salir</a>
        </div>
    </nav>
</div>

<div class="main-content">
    <div class="cintillo"></div>
    
    <header class="header-flex">
        <div>
            <h1>Gestión de Profesores</h1>
            <div class="stats-tag">Docentes en nómina: <strong><?php echo $total; ?></strong></div>
        </div>
        <a href="registrar_profesor.php" class="btn-add">+ Registrar Profesor</a>
    </header>

    <div class="data-card">
        <table>
            <thead>
                <tr>
                    <th>Cédula</th>
                    <th>Nombre Completo</th>
                    <th>Especialidad</th>
                    <th>Teléfono</th>
                    <th style="text-align:center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($conexion, "SELECT * FROM profesores");
                if (mysqli_num_rows($res) > 0):
                    while ($row = mysqli_fetch_assoc($res)): ?>
                        <tr>
                            <td><b style="color: var(--primary-prof);"><?php echo $row['cedula']; ?></b></td>
                            <td style="font-weight: 500;">
                                <div style="display: flex; align-items: center;">
                                    <div class="prof-initial"><?php echo strtoupper(substr($row['nombres'], 0, 1)); ?></div>
                                    <?php echo $row['nombres'] . " " . $row['apellidos']; ?>
                                </div>
                            </td>
                            <td><span style="color: #64748b; font-size: 13px; font-weight: 600;"><?php echo strtoupper($row['especialidad']); ?></span></td>
                            <td><?php echo $row['telefono']; ?></td>
                            <td style="text-align:center;" class="acciones">
                                <a href="editar_profesor.php?id=<?php echo $row['id']; ?>" title="Editar">✏️</a>
                                <a href="auth/eliminar_profesor.php?id=<?php echo $row['id']; ?>" 
                                   style="color: var(--danger);" 
                                   onclick="return confirm('¿Está seguro de eliminar a este profesor? Se borrará también su cuenta de acceso.');"
                                   title="Eliminar">🗑️</a>
                            </td>
                        </tr>
                <?php endwhile; 
                else: ?>
                    <tr><td colspan="5" style="text-align:center; padding: 60px; color: #94a3b8;">
                        <img src="img/empty.png" style="width: 50px; opacity: 0.3; display: block; margin: 0 auto 10px;">
                        No hay profesores registrados en el sistema.
                    </td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>