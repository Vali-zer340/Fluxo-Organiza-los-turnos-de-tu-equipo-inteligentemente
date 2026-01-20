<?php
session_start();
include("../conexion.php");

if (strtolower($_SESSION['rol']) !== 'admin') {
    header("Location: /fluxo/login.php");
    exit();
}

$id = $_POST['id'];
$fecha = $_POST['fecha'];
$hora_inicio = $_POST['hora_inicio'];
$hora_fin = $_POST['hora_fin'];
$estado_id = $_POST['estado_id'];

$stmt = $conn->prepare("
    UPDATE turnos 
    SET fecha=?, hora_inicio=?, hora_fin=?, estado_id=?
    WHERE id=?
");
$stmt->bind_param("sssii", $fecha, $hora_inicio, $hora_fin, $estado_id, $id);
$stmt->execute();

header("Location: ver_turnos.php?updated=1");
exit();
