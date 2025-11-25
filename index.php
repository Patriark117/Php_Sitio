<?php
session_start();
$logged = isset($_SESSION['user_id']);
$username = $_SESSION['username'] ?? '';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Inicio - PHP Auth</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <div class="container">
        <h1>Sitio PHP básico</h1>
        <?php if ($logged): ?>
            <p>Bienvenido, <strong><?php echo htmlspecialchars($username); ?></strong>!</p>
            <p><a href="logout.php">Cerrar sesión</a></p>
        <?php else: ?>
            <p>No has iniciado sesión.</p>
            <p><a href="login.php">Iniciar sesión</a> · <a href="register.php">Registrarse</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
