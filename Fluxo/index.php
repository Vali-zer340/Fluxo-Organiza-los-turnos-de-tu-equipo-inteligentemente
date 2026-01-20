<?php
session_start();

if (isset($_SESSION['rol'])) {
    if (strtolower($_SESSION['rol']) === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: empleado_dashboard.php");
    }
    exit();
}

// Si no hay sesión → login
header("Location: login.php");
exit();
