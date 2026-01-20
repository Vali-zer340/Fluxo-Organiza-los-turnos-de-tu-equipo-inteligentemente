<?php
session_start();
include("../conexion.php");

if (strtolower($_SESSION['rol']) !== 'admin') {
    header("Location: /fluxo/login.php");
    exit();
}

$turnos = $conn->query("
    SELECT t.id, u.nombre, t.fecha, t.hora_inicio, t.hora_fin, e.nombre AS estado
    FROM turnos t
    JOIN usuarios u ON t.empleado_id = u.id_usuario
    JOIN estados_turno e ON t.estado_id = e.id
    ORDER BY t.fecha DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Turnos</title>
    <link rel="stylesheet" href="/fluxo/css/dashboard.css">
</head>
<body>

<?php include($_SERVER['DOCUMENT_ROOT']."/fluxo/layouts/sidebar.php"); ?>

<div class="main-content">
    <h2 div class="page-title">Listado de Turnos</h2>

    <table id="tabla3" border="2" cellpadding="8">
        <tr>
            <th>Empleado</th>
            <th>Fecha</th>
            <th>Inicio</th>
            <th>Fin</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>

        <?php while ($t = $turnos->fetch_assoc()) { ?>
        <tr>
            <td><?= $t['nombre'] ?></td>
            <td><?= $t['fecha'] ?></td>
            <td><?= $t['hora_inicio'] ?></td>
            <td><?= $t['hora_fin'] ?></td>
            <td><?= $t['estado'] ?></td>
            <td>
                <a href="editar_turno.php?id=<?= $t['id'] ?>">✏️</a>
                <a href="eliminar_turno.php?id=<?= $t['id'] ?>"
                   onclick="return confirm('¿Eliminar este turno?')">🗑</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
