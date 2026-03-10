<?php
session_start();
require_once('config/db.php');

// SEGURIDAD: Permitir admin O profesor
if (!isset($_SESSION['rol']) || ($_SESSION['rol'] !== 'admin' && $_SESSION['rol'] !== 'profesor')) {
    header("Location: index.php");
    exit();
}

$id_alumno = mysqli_real_escape_string($conexion, $_GET['id']);

// 1. Datos del Alumno
$res_alu = mysqli_query($conexion, "SELECT * FROM alumnos WHERE id = '$id_alumno'");
$alu = mysqli_fetch_assoc($res_alu);

if (!$alu) { echo "Alumno no encontrado"; exit(); }

// 2. Resumen de Asistencia
$res_asis_count = mysqli_query($conexion, "SELECT 
    SUM(CASE WHEN estado = 'Presente' THEN 1 ELSE 0 END) as total_presente,
    SUM(CASE WHEN estado = 'Ausente' THEN 1 ELSE 0 END) as total_ausente
    FROM asistencia WHERE id_alumno = '$id_alumno'");
$asis_stats = mysqli_fetch_assoc($res_asis_count);

$total_clases = ($asis_stats['total_presente'] ?? 0) + ($asis_stats['total_ausente'] ?? 0);
$porcentaje_asis = ($total_clases > 0) ? round(($asis_stats['total_presente'] / $total_clases) * 100) : 0;

// 3. Función de Notas
function calcularTotalLapso($conexion, $id_alumno, $lapso) {
    $q = "SELECT SUM((puntaje * porcentaje) / 100) as total FROM notas WHERE id_alumno = '$id_alumno' AND lapso = '$lapso'";
    $res = mysqli_query($conexion, $q);
    $data = mysqli_fetch_assoc($res);
    return $data['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Expediente: <?php echo $alu['apellidos']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/expediente.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo-container">
            <img src="img/logo.png" alt="Logo">
            <h2 style="font-size: 1.1rem; margin-top:10px;">Liceo Silva</h2>
        </div>
        <nav>
            <a href="javascript:history.back()" class="nav-link">
                <span>⬅️</span> Volver a la lista
            </a>
            <a href="dashboard_admin.php" class="nav-link">
                <span>🏠</span> Dashboard
            </a>
        </nav>
    </div>

    <div class="main">
        <div class="cintillo"></div>
        
        <div class="header-perfil">
            <div class="foto-perfil">
                <?php echo strtoupper(substr($alu['nombres'], 0, 1)); ?>
            </div>
            <div>
                <div style="display:flex; align-items:center; gap: 10px;">
                    <h1 style="margin:0; font-size: 1.8rem; letter-spacing: -1px;"><?php echo $alu['apellidos'] . ", " . $alu['nombres']; ?></h1>
                    <span class="lapso-tag">ACTIVO</span>
                </div>
                <p style="margin:5px 0 0; color: var(--slate); font-weight: 500;">
                    Cédula: <?php echo $alu['cedula']; ?> • <?php echo $alu['año']; ?>° Año de Educación
                </p>
            </div>
        </div>

        <div class="grid-expediente">
            <div class="col-left">
                <div class="glass-card">
                    <div class="card-title">📊 Asistencia</div>
                    <div class="stats-container">
                        <div class="asistencia-numero"><?php echo $porcentaje_asis; ?>%</div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo $porcentaje_asis; ?>%"></div>
                        </div>
                        <div style="display:flex; justify-content: space-around; margin-top: 15px;">
                            <div>
                                <small style="color:var(--slate)">Presente</small><br>
                                <b style="color: #10b981;"><?php echo $asis_stats['total_presente'] ?? 0; ?></b>
                            </div>
                            <div>
                                <small style="color:var(--slate)">Ausente</small><br>
                                <b style="color: #ef4444;"><?php echo $asis_stats['total_ausente'] ?? 0; ?></b>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="glass-card" style="background: var(--dark); color: white;">
                    <div class="card-title" style="color: #94a3b8;">📌 Datos Rápidos</div>
                    <p style="font-size: 0.85rem; margin-bottom: 10px;">Alumno regular del plantel.</p>
                    <small style="opacity: 0.6;">Periodo Académico Vigente</small>
                </div>
            </div>

            <div class="col-right">
                <?php for($l=1; $l<=3; $l++): 
                    $total_lapso = calcularTotalLapso($conexion, $id_alumno, $l);
                ?>
                <div class="glass-card">
                    <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <div class="card-title" style="margin:0;">📝 Calificaciones Lapso <?php echo $l; ?></div>
                        <div class="badge-nota-final">
                            <small style="font-size: 0.6rem; text-transform: uppercase; color: var(--slate);">Acumulado</small>
                            <?php echo number_format($total_lapso, 2); ?>
                        </div>
                    </div>
                    
                    <table>
                        <thead>
                            <tr>
                                <th>Asignatura</th>
                                <th>Evaluación / Detalle</th>
                                <th style="text-align: right;">Nota</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $sql_n = "SELECT n.*, m.nombre as mat FROM notas n 
                                      JOIN materias m ON n.id_materia = m.id 
                                      WHERE n.id_alumno = '$id_alumno' AND n.lapso = '$l'
                                      ORDER BY m.nombre ASC";
                            $res_n = mysqli_query($conexion, $sql_n);
                            
                            if(mysqli_num_rows($res_n) > 0):
                                while($n = mysqli_fetch_assoc($res_n)): ?>
                                <tr>
                                    <td><span class="materia-name"><?php echo $n['mat']; ?></span></td>
                                    <td><span class="materia-eval"><?php echo $n['titulo_evaluacion']; ?> (<?php echo $n['porcentaje']; ?>%)</span></td>
                                    <td style="text-align: right; font-weight: 700; color: var(--accent);">
                                        <?php echo number_format($n['puntaje'], 1); ?>
                                    </td>
                                </tr>
                                <?php endwhile;
                            else: ?>
                                <tr>
                                    <td colspan="3" style="text-align: center; color: var(--slate); padding: 30px;">
                                        No hay notas registradas para este periodo.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</body>
</html>