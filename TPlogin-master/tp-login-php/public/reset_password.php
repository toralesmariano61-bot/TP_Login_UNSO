<?php
declare(strict_types=1);
require_once __DIR__ . '/../vendor/autoload.php';
use App\Service\AuthService;

$token = $_GET['token'] ?? '';
$errors = [];
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $auth = new AuthService();
    $ok = $auth->resetPassword($token, $password);
    if ($ok) {
        $message = 'Contraseña restablecida. Puedes ingresar con la nueva contraseña.';
    } else {
        $errors[] = 'Token inválido o expirado.';
    }
}

require __DIR__ . '/../templates/header.php';
?>
<div class="main-container">
  <div class="login-wrapper">
    <div class="panel-derecho">
      <h2>Restablecer contraseña</h2>
      <?php if ($message): ?>
        <p><?=htmlspecialchars($message)?></p>
      <?php else: ?>
        <?php if ($errors): foreach ($errors as $e): ?>
          <p style="color:red;"><?=htmlspecialchars($e)?></p>
        <?php endforeach; endif; ?>
        <form method="post">
          <div class="input-group">
            <input type="hidden" name="token" value="<?=htmlspecialchars($token)?>">
            <input name="password" type="password" placeholder="Nueva contraseña" required>
          </div>
          <button class="login-button" type="submit">Restablecer</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../templates/footer.php';
