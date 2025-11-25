<?php
session_start();
require_once 'config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (strlen($username) < 3) $errors[] = 'El usuario debe tener al menos 3 caracteres.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido.';
    if (strlen($password) < 6) $errors[] = 'La contraseña debe tener al menos 6 caracteres.';
    if ($password !== $password2) $errors[] = 'Las contraseñas no coinciden.';

    if (!$errors) {
        $conn = db_connect();
        // comprobar si email o username ya existe
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1');
        $stmt->bind_param('ss', $email, $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'El email o usuario ya está en uso.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
            $insert->bind_param('sss', $username, $email, $hash);
            if ($insert->execute()) {
                $_SESSION['user_id'] = $insert->insert_id;
                $_SESSION['username'] = $username;
                header('Location: index.php');
                exit;
            } else {
                $errors[] = 'Error al crear el usuario.';
            }
        }
        $stmt->close();
        $conn->close();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Registro - PHP Auth</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <div class="container form">
        <h2>Registrarse</h2>
        <?php if ($errors): ?>
            <div class="errors">
                <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form method="post" action="register.php">
            <label>Usuario
                <input type="text" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" required>
            </label>
            <label>Email
                <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
            </label>
            <label>Contraseña
                <input type="password" name="password" required>
            </label>
            <label>Repetir contraseña
                <input type="password" name="password2" required>
            </label>
            <button type="submit">Crear cuenta</button>
        </form>
        <p><a href="login.php">¿Ya tienes cuenta? Inicia sesión</a></p>
    </div>
</body>
</html>
