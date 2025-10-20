<?php
declare(strict_types=1);
require_once __DIR__ . '/../vendor/autoload.php';
use App\Service\AuthService;

$message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $auth = new AuthService();
    $auth->requestPasswordReset($email);
    $message = 'Si existe una cuenta con ese correo, se envió un enlace de restablecimiento.';
}

require __DIR__ . '/../templates/header.php';
require __DIR__ . '/../templates/reset_form.php';
require __DIR__ . '/../templates/footer.php';
