<?php
session_start();
include("../conexion.php");

if (strtolower($_SESSION['rol']) !== 'admin') {
    header("Location: /fluxo/login.php");
    exit();
}

$id = $_GET['id'];

$turno = $conn->query("
    SELECT * FROM turnos WHERE id = $id
")->fetch_assoc();

$estados = $conn->query("SELECT * FROM estados_turno");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Turno</title>
    <link rel="stylesheet" href="/fluxo/css/dashboard.css">
</head>
<body>

<?php include($_SERVER['DOCUMENT_ROOT']."/fluxo/layouts/sidebar.php"); ?>

<div class="main-content">
    <h2>Editar Turno</h2>

    <form action="actualizar_turno.php" method="POST">
        <input type="hidden" name="id" value="<?= $turno['id'] ?>">

        <label>Fecha</label>
        <input type="date" name="fecha" value="<?= $turno['fecha'] ?>" required>

        <label>Hora inicio</label>
        <input type="time" name="hora_inicio" value="<?= $turno['hora_inicio'] ?>" required>

        <label>Hora fin</label>
        <input type="time" name="hora_fin" value="<?= $turno['hora_fin'] ?>" required>

        <label>Estado</label>
        <select name="estado_id">
            <?php while ($e = $estados->fetch_assoc()) { ?>
                <option value="<?= $e['id'] ?>"
                    <?= $e['id'] == $turno['estado_id'] ? 'selected' : '' ?>>
                    <?= $e['nombre'] ?>
                </option>
            <?php } ?>
        </select>

        <br><br>
        <button type="submit">Actualizar Turno</button>
    </form>
</div>

</body>
</html>
