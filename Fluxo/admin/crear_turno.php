

<?php
session_start();
include("../conexion.php");

if (strtolower($_SESSION['rol']) !== 'admin') {
    header("Location: /fluxo/login.php");
    exit();
}

$empleados = $conn->query("SELECT id_usuario, nombre FROM usuarios WHERE rol = 'empleado'");
$estados = $conn->query("SELECT id, nombre FROM estados_turno");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear turno</title>
    <link rel="stylesheet" href="/fluxo/css/dashboard.css">
</head>
<body>

<div class="layout">
    <?php include($_SERVER['DOCUMENT_ROOT'] . "/fluxo/layouts/sidebar.php"); ?>

    <div class="main-content">
        <h1 class="page-title">Crear Turno</h1>

        <form class="card-form" action="guardar_turno.php" method="POST">

            <div class="form-group">
                <label>Empleado</label>
                <select name="empleado_id" required>
                    <?php while ($e = $empleados->fetch_assoc()) { ?>
                        <option value="<?= $e['id_usuario'] ?>">
                            <?= $e['nombre'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Fecha</label>
                <input type="date" name="fecha" required>
            </div>

            <div class="form-group">
                <label>Hora inicio</label>
                <input type="time" name="hora_inicio" required>
            </div>

            <div class="form-group">
                <label>Hora fin</label>
                <input type="time" name="hora_fin" required>
            </div>

            <div class="form-group">
                <label>Estado</label>
                <select name="estado_id" required>
                    <?php while ($s = $estados->fetch_assoc()) { ?>
                        <option value="<?= $s['id'] ?>">
                            <?= $s['nombre'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <button type="submit" action="guardar_turno.php" class="btn-primary">
                Guardar Turno
            </button>

        </form>
    </div>
</div>

</body>


