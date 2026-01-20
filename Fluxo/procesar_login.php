<?php
session_start();
include("conexion.php");

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        $_SESSION['usuario'] = $user['nombre'];
        $_SESSION['rol'] = $user['rol'];

        if (strtolower($user['rol']) === 'admin') {
            header("Location: /fluxo/admin_dashboard.php");
        } else {
            header("Location: /fluxo/empleado_dashboard.php");
        }
        exit();
    }
}

echo "Credenciales incorrectas";
