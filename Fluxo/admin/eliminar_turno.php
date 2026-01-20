<?php
session_start();
include("../conexion.php");

if (strtolower($_SESSION['rol']) !== 'admin') {
    header("Location: /fluxo/login.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM turnos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: ver_turnos.php?deleted=1");
exit();
