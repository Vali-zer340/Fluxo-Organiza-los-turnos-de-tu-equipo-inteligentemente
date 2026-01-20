<?php
session_start();
include("../conexion.php");

if (strtolower($_SESSION['rol']) !== 'empleado') {
    header("Location: /fluxo/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Asistencia</title>
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<?php include("../layouts/sidebar.php"); ?>

<div class="main-content">
    <h2>Mi Asistencia</h2>

    <p>Aquí se mostrará la asistencia del empleado.</p>
</div>

</body>
</html>
