<?php
session_start();
if (strtolower($_SESSION['rol']) !== 'empleado') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Empleado</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

<?php include("layouts/sidebar.php"); ?>

<div class="main-content">
    <h1 class="page-title">Panel Empleado</h1>
    <p>Bienvenido, <?php echo $_SESSION['usuario']; ?></p>

    <p>Aquí se mostrarán tus turnos asignados.</p>
</div>

</body>
</html>


<?php


include("conexion.php");

if (!isset($_SESSION['rol']) || strtolower($_SESSION['rol']) !== 'empleado') {
    header("Location: /fluxo/login.php");
    exit();
}

$usuario_nombre = $_SESSION['usuario'];

/* Obtener ID del empleado */
$stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE nombre = ?");
$stmt->bind_param("s", $usuario_nombre);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
$empleado_id = $usuario['id_usuario'];

/* Obtener turnos del empleado */
$sql = "
    SELECT 
        t.fecha,
        t.hora_inicio,
        t.hora_fin,
        e.nombre AS estado
    FROM turnos t
    JOIN estados_turno e ON t.estado_id = e.id
    WHERE t.empleado_id = ?
    ORDER BY t.fecha, t.hora_inicio
";

$turnos = $conn->prepare($sql);
$turnos->bind_param("i", $empleado_id);
$turnos->execute();
$resultado = $turnos->get_result();
?>



<table id="tabla2u" border="1" cellpadding="8">
    <tr>
        <th>Fecha</th>
        <th>Hora Inicio</th>
        <th>Hora Fin</th>
        <th>Estado</th>
    </tr>

    <?php if ($resultado->num_rows > 0): ?>
        <?php while ($row = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $row['fecha'] ?></td>
                <td><?= $row['hora_inicio'] ?></td>
                <td><?= $row['hora_fin'] ?></td>
                <td><?= $row['estado'] ?></td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">No tienes turnos asignados.</td>
        </tr>
    <?php endif; ?>
</table>
