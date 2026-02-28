<?php
session_start();

function estaAutenticado(): bool {
    return isset($_SESSION['usuario_id']);
}

function requerirAuth(): void {
    if (!estaAutenticado()) {
        header('Location: /gestor_torneos_futbol/index.php');
        exit;
    }
}

function login(PDO $pdo, string $email, string $password): bool {
    $stmt = $pdo->prepare('SELECT id, nombre, password FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario['password'])) {
        $_SESSION['usuario_id']     = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        return true;
    }
    return false;
}

function logout(): void {
    session_destroy();
    header('Location: /gestor_torneos_futbol/index.php');
    exit;
}
