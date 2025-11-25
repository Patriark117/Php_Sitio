<?php
session_start();
require_once 'config.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido.';
    if (!$errors) {
        $conn = db_connect();
        $stmt = $conn->prepare('SELECT id, username, password FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $username, $hash);
            $stmt->fetch();
            if (password_verify($password, $hash)) {
                // login correcto
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                header('Location: index.php');
                exit;
            } else {
                $errors[] = 'Credenciales incorrectas.';
            }
        } else {
            $errors[] = 'Credenciales incorrectas.';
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
    <title>Login - PHP Auth</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <div class="container form">
        <h2>Iniciar sesión</h2>
        <?php if ($errors): ?>
            <div class="errors">
                <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form method="post" action="login.php">
            <label>Email
                <input type="email" name="email" required>
            </label>
            <label>Contraseña
                <input type="password" name="password" required>
            </label>
            <button type="submit">Entrar</button>
        </form>
        <p><a href="register.php">Crear cuenta</a></p>
    </div>
</body>
</html>
