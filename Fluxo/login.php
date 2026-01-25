<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Fluxo</title>
    <link rel="stylesheet" href="/fluxo/css/login-style.css">
</head>
<body>

<h2 class="page-title">Iniciar Sesión</h2>

<form class="card-form" method="POST" action="procesar_login.php">
    <div class="form-group">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>
    </div>
    <div class="form-group">
    <label>Contraseña:</label><br>
    <input type="password" name="password" required><br><br>
    </div>
    <button type="submit" class="btn-primary">Ingresar</button>
</form>

</body>
</html>
