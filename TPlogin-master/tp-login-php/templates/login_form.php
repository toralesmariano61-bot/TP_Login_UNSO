<div class="main-container">
  <div class="login-wrapper">
    <div class="panel-izquierdo">
      <div class="logo">TP</div>
      <h2>Bienvenido</h2>
      <h1>Inicia sesión</h1>
    </div>
    <div class="panel-derecho">
      <h2>Ingresar</h2>
      <p>Introduce tus credenciales</p>
      <?php if (!empty($errors)): foreach ($errors as $e): ?>
        <p style="color:red"><?=htmlspecialchars($e)?></p>
      <?php endforeach; endif; ?>
      <form method="post">
        <div class="input-group">
          <input name="email" type="email" placeholder="Email" required>
        </div>
        <div class="input-group">
          <input name="password" type="password" placeholder="Password" required>
        </div>
        <button class="login-button" type="submit">Entrar</button>
      </form>
      <div class="links">
        <a href="register.php">Registrarse</a>
        <a href="reset_request.php">Olvidé mi contraseña</a>
      </div>
    </div>
  </div>
</div>
