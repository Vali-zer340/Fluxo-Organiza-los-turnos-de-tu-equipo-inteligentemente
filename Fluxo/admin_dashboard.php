<?php
session_start();


if (strtolower($_SESSION['rol']) !== 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

<?php include("layouts/sidebar2.php"); ?>

<div class="main-content">
    <h1>Panel de Administración</h1>
    <p>Bienvenido, <?php echo $_SESSION['usuario']; ?></p>

    <?php if (isset($_GET['success'])): ?>
    <p style="color: green;">✅ Turno guardado exitosamente</p>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] === 'solapamiento'): ?>
    <p style="color: red;">❌ El empleado ya tiene un turno en ese horario</p>
<?php endif; ?>


</div>

</body>
</html>


<?php

include("conexion.php");

$sql = "
    SELECT 
        t.id,
        u.nombre AS empleado,
        t.fecha,
        t.hora_inicio,
        t.hora_fin,
        e.nombre AS estado
    FROM turnos t
    JOIN usuarios u ON t.empleado_id = u.id_usuario
    JOIN estados_turno e ON t.estado_id = e.id
    ORDER BY t.fecha, t.hora_inicio
";

$result = $conn->query($sql);
?>


<table id="tabla1" , border="1" cellpadding="8">
    <tr>
        <th>Empleado</th>
        <th>Fecha</th>
        <th>Hora Inicio</th>
        <th>Hora Fin</th>
        <th>Estado</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['empleado'] ?></td>
                <td><?= $row['fecha'] ?></td>
                <td><?= $row['hora_inicio'] ?></td>
                <td><?= $row['hora_fin'] ?></td>
                <td><?= $row['estado'] ?></td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">No hay turnos registrados.</td>
        </tr>
    <?php endif; ?>
</table>


<?php
if (!isset($_SESSION['rol']) || strtolower($_SESSION['rol']) !== 'admin') {
    header("Location: /fluxo/login.php");
    exit();
}
?>


