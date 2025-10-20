<?php
declare(strict_types=1);
require_once __DIR__ . '/../vendor/autoload.php';
// If user already logged in, send to home, otherwise to login
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['user_id'])) {
	header('Location: home.php');
	exit;
}
header('Location: login.php');
exit;
