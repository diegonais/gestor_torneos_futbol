<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funciones.php';

// Si ya está logueado, redirigir al dashboard
if (estaAutenticado()) {
    redirigir('/gestor_torneos_futbol/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = 'Por favor completa todos los campos.';
    } elseif (login($pdo, $email, $password)) {
        redirigir('/gestor_torneos_futbol/dashboard.php');
    } else {
        $error = 'Correo o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html> 
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TorneosPro — Iniciar sesión</title>
    <link rel="stylesheet" href="/gestor_torneos_futbol/assets/css/main.css">
</head>
<body class="login-page">

<div class="login-box">
    <div class="login-logo">
        <span class="icon">⚽</span>
        <h1>TorneosPro</h1>
        <p>Sistema gestor de torneos de fútbol</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label class="form-label" for="email">Correo electrónico</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                placeholder="admin@torneos.com"
                value="<?= e($_POST['email'] ?? '') ?>"
                required
                autofocus
            >
        </div>
        <div class="form-group">
            <label class="form-label" for="password">Contraseña</label>
            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                placeholder="••••••••"
                required
            >
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:8px;">
            Iniciar sesión
        </button>
    </form>
</div>

</body>
</html>
