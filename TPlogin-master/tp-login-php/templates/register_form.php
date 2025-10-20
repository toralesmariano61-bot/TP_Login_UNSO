<div class="main-container">
  <div class="login-wrapper">
    <div class="panel-izquierdo">
      <div class="logo">TP</div>
      <h2>Crea tu cuenta</h2>
    </div>
    <div class="panel-derecho">
      <h2>Registro</h2>
      <?php if (!empty($errors)): foreach ($errors as $e): ?>
        <p style="color:red"><?=htmlspecialchars($e)?></p>
      <?php endforeach; endif; ?>
      <form method="post">
        <div class="input-group">
          <input name="fullname" type="text" placeholder="Nombre completo" required>
        </div>
        <div class="input-group">
          <input name="email" type="email" placeholder="Email" required>
        </div>
        <div class="input-group">
          <input name="birthdate" type="date" required>
        </div>
        <div class="input-group">
          <input name="password" type="password" placeholder="Password" required>
        </div>
  <button class="login-button" type="submit">Registrarme</button>
  <button type="button" class="login-button secondary" onclick="location.href='login.php'">Volver</button>
      </form>
    </div>
  </div>
</div>
