<?php
session_start();
include("../conexion.php");

if (strtolower($_SESSION['rol']) !== 'empleado') {
    header("Location: /fluxo/login.php");
    exit();
}

$email = $_SESSION['usuario'];

$sql = "
SELECT 
    t.fecha,
    t.hora_inicio,
    t.hora_fin,
    e.nombre AS estado
FROM turnos t
INNER JOIN usuarios u ON t.empleado_id = u.id_usuario
INNER JOIN estados_turno e ON t.estado_id = e.id
WHERE u.nombre = ?
ORDER BY t.fecha DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis turnos</title>
    <link rel="stylesheet" href="/fluxo/css/dashboard.css">
</head>
<body>


<?php include("../layouts/sidebar2.php"); ?>


<div class="main-content">
<h2 class="page-title">Mis Turnos</h2>
    <p>Aquí se mostrarán tus turnos asignados.</p>
</div>


<table id="tabla2u" border="1" cellpadding="8">
    <tr>
        <th>Fecha</th>
        <th>Inicio</th>
        <th>Fin</th>
        <th>Estado</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['fecha'] ?></td>
            <td><?= $row['hora_inicio'] ?></td>
            <td><?= $row['hora_fin'] ?></td>
            <td><?= $row['estado'] ?></td>
        </tr>
    <?php } ?>
</table>
