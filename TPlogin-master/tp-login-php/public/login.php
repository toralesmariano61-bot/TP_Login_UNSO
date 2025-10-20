<?php
declare(strict_types=1);
require_once __DIR__ . '/../vendor/autoload.php';
use App\Service\AuthService;

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $auth = new AuthService();
    $user = $auth->login($email, $password);
    if ($user) {
        // inicio de sesión exitoso: guardar en sesión y redirigir a home
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'] ?? 'user';
        header('Location: home.php');
        exit;
    }
    $errors[] = 'Email o contraseña inválidos.';
}

require __DIR__ . '/../templates/header.php';
require __DIR__ . '/../templates/login_form.php';
require __DIR__ . '/../templates/footer.php';
