<div class="main-container">
  <div class="login-wrapper">
    <div class="panel-izquierdo">
      <div class="logo">TP</div>
      <h2>Recuperar acceso</h2>
    </div>
    <div class="panel-derecho">
      <h2>Solicitar restablecimiento</h2>
      <?php if (!empty($message)): ?>
        <p><?=htmlspecialchars($message)?></p>
      <?php endif; ?>
      <form method="post">
        <div class="input-group">
          <input name="email" type="email" placeholder="Tu correo" required>
        </div>
        <button class="login-button" type="submit">Enviar enlace</button>
        <button type="button" class="login-button secondary" onclick="location.href='login.php'">Volver</button>
      </form>
    </div>
  </div>
</div>
