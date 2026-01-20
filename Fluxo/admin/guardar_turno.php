<?php
session_start();
include("../conexion.php");

if (strtolower($_SESSION['rol']) !== 'admin') {
    header("Location: /fluxo/login.php");
    exit();
}

$empleado_id = $_POST['empleado_id'];
$fecha = $_POST['fecha'];
$hora_inicio = $_POST['hora_inicio'];
$hora_fin = $_POST['hora_fin'];
$estado_id = $_POST['estado_id'];

/* Validación de solapamiento */
$check = $conn->prepare("
    SELECT id FROM turnos 
    WHERE empleado_id = ? 
    AND fecha = ?
    AND (
        (? BETWEEN hora_inicio AND hora_fin)
        OR (? BETWEEN hora_inicio AND hora_fin)
    )
");
$check->bind_param("isss", $empleado_id, $fecha, $hora_inicio, $hora_fin);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    header("Location: /fluxo/admin_dashboard.php?error=solapamiento");
    exit();

}

$sql = $conn->prepare("
    INSERT INTO turnos (empleado_id, fecha, hora_inicio, hora_fin, estado_id)
    VALUES (?, ?, ?, ?, ?)
");
$sql->bind_param("isssi", $empleado_id, $fecha, $hora_inicio, $hora_fin, $estado_id);
$sql->execute();

header("Location: /fluxo/admin_dashboard.php?success=1");
exit();
