<?php
if (!isset($_SESSION['rol'])) {
    header("Location: login.php");
    exit();
}

$rol = strtolower($_SESSION['rol']);
?>

<div class="sidebar">
    <h2>Fluxo</h2>

    <ul>
        <?php if ($rol === 'admin'): ?>
            <li><a href="/fluxo/admin_dashboard.php">Inicio</a></li>
            <li><a href="/fluxo/admin/crear_turno.php">Crear Turno</a></li>
            <li><a href="/fluxo/admin/ver_turnos.php">Ver Turnos</a></li>
            <li class="logout"><a href="/fluxo/logout.php">Cerrar Sesión</a></li>
        <?php else: ?>
            <li><a href="/fluxo/empleado/mi_asistencia.php">Mi Asistencia</a></li>
            <li><a href="/fluxo/empleado/mis_turnos.php">Mis Turnos</a></li>
            <li><a href="/fluxo/logout.php">Cerrar Sesión</a></li>
            <?php endif; ?>

        
    </ul>
</div>
