<?php
declare(strict_types=1);
require_once __DIR__ . '/../vendor/autoload.php';
use App\Service\AuthService;

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'email' => $_POST['email'] ?? '',
        'fullname' => $_POST['fullname'] ?? '',
        'password' => $_POST['password'] ?? '',
        'birthdate' => $_POST['birthdate'] ?? '',
    ];
    $auth = new AuthService();
    $result = $auth->register($data);
    if ($result['ok']) {
        header('Location: login.php');
        exit;
    }
    $errors = $result['errors'];
}

require __DIR__ . '/../templates/header.php';
require __DIR__ . '/../templates/register_form.php';
require __DIR__ . '/../templates/footer.php';
