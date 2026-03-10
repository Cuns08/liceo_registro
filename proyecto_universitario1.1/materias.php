<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}
require_once('config/db.php');

// Consulta original: p.nombres y p.apellidos coinciden con tu tabla
$query = "SELECT m.*, p.nombres as prof_nom, p.apellidos as prof_ape 
          FROM materias m 
          LEFT JOIN profesores p ON m.id_profesor = p.id 
          ORDER BY m.año ASC, m.nombre ASC";
$res = mysqli_query($conexion, $query);

$admin_name = $_SESSION['user'] ?? $_SESSION['usuario'] ?? 'Administrador';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Materias - Liceo Silva</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { 
            --primary-mat: #0891b2; /* Color Cian/Esmeralda para Materias */
            --accent-mat: #22d3ee;
            --bg: #f8fafc; 
            --dark: #0f172a; 
            --sidebar-width: 260px;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background: var(--bg); 
            margin: 0; 
            display: flex; 
            color: #1e293b;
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
        }

        .sidebar h2 { 
            font-size: 1.5rem; 
            margin-bottom: 40px; 
            padding-left: 10px;
            border-left: 4px solid var(--primary-mat);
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
        .active { background: var(--primary-mat) !important; color: white !important; box-shadow: 0 4px 12px rgba(8, 145, 178, 0.3); }

        /* --- CONTENIDO PRINCIPAL --- */
        .main-content { 
            flex: 1; 
            margin-left: var(--sidebar-width); 
            padding: 40px; 
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        h1 { font-size: 2rem; margin: 0; letter-spacing: -1px; color: var(--dark); }

        .admin-tag { font-size: 0.85rem; color: #64748b; background: white; padding: 5px 15px; border-radius: 20px; border: 1px solid #e2e8f0; margin-top: 5px; display: inline-block; }

        /* --- TARJETA DE TABLA CON BORDE INFERIOR --- */
        .table-card { 
            background: white; 
            padding: 30px; 
            border-radius: 24px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.03); 
            border-bottom: 6px solid var(--primary-mat); /* Borde diferenciador */
            margin-top: 30px;
        }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 18px; border-bottom: 2px solid #f1f5f9; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 18px; border-bottom: 1px solid #f1f5f9; font-size: 15px; }
        tr:hover td { background: #f8fafc; }
        
        /* --- BADGES --- */
        .badge { padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .b-1 { background: #dbeafe; color: #1e40af; }
        .b-2 { background: #dcfce7; color: #15803d; }
        .b-3 { background: #fef3c7; color: #b45309; }

        /* --- BOTÓN ASIGNAR (Logica original) --- */
        .btn-link { 
            color: var(--primary-mat); 
            text-decoration: none; 
            font-weight: 700; 
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.2s;
            padding: 8px 15px;
            background: #ecfeff;
            border-radius: 10px;
        }

        .btn-link:hover { 
            background: var(--primary-mat); 
            color: white;
            transform: scale(1.05);
        }

        .mat-icon {
            width: 35px; height: 35px; background: #ecfeff; color: var(--primary-mat);
            border-radius: 10px; display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.2rem; margin-right: 12px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Liceo Silva</h2>
    <nav>
        <a href="dashboard_admin.php"><span>🏠</span> Dashboard</a>
        <a href="alumnos.php"><span>👨‍🎓</span> Alumnos</a>
        <a href="profesores.php"><span>👨‍🏫</span> Profesores</a>
        <a href="materias.php" class="active"><span>📚</span> Materias</a>
        <div style="margin-top: 50px;">
            <a href="auth/logout.php" style="color: #fda4af;"><span>🚪</span> Salir</a>
        </div>
    </nav>
</div>

<div class="main-content">
    <header>
        <h1>Control de Materias</h1>
        <div class="admin-tag">Administrador: <b><?php echo $admin_name; ?></b></div>
    </header>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Asignatura</th>
                    <th>Año Académico</th>
                    <th>Profesor Encargado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($res)): 
                    $b = ($row['año'] == '1ero') ? 'b-1' : (($row['año'] == '2do') ? 'b-2' : 'b-3');
                ?>
                <tr>
                    <td style="font-weight: 600; display: flex; align-items: center;">
                        <div class="mat-icon">📖</div>
                        <?php echo $row['nombre']; ?>
                    </td>
                    <td><span class="badge <?php echo $b; ?>"><?php echo $row['año']; ?> Año</span></td>
                    <td style="color: #64748b;">
                        <?php echo $row['prof_nom'] ? "👤 ".$row['prof_nom']." ".$row['prof_ape'] : "<i>⚠ Sin asignar</i>"; ?>
                    </td>
                    <td>
                        <a href="asignar_materia.php?id=<?php echo $row['id']; ?>" class="btn-link">
                           🔗 Asignar
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>