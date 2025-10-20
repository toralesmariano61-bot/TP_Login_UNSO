# TP Login (PHP 8.2 + MySQL)

Trabajo Práctico: flujo de registro, login y reseteo de contraseñas.

Contenido implementado
- Registro de usuario (email, fullname, birthdate, password). Validaciones server-side y guardado con bcrypt.
- Login (email + password). Hashing con bcrypt y rehash automático si es necesario.
- Reseteo de contraseña por token (solicitud que genera token en tabla `password_resets` y endpoint para establecer nueva contraseña).
- Auditoría: todos los eventos importantes (register/login/reset success/fail, requests) se registran en la tabla `auth_events`.
- Panel de administrador (`public/home.php`) que muestra los últimos eventos en una tabla (requiere usuario con `role = 'admin'`).
- Sesiones simples con `$_SESSION` para persistir login (user_id y user_role).

Política de contraseñas
- La contraseña debe tener al menos 8 caracteres e incluir al menos una mayúscula, una minúscula, un número y un carácter especial.

Esquema de base de datos (resumen)
- `users` — usuarios (id UUID, email, fullname, password_hash, birthdate, role, is_locked, created_at)
- `password_resets` — tokens de reseteo (user_id, token, expires_at, used, created_at)
- `auth_events` — eventos de autenticación (user_id NULLable, event_type, ip, user_agent, meta JSON/text, created_at)

Instalación y ejecución local
1. Crear la base de datos y las tablas ejecutando `sql/schema.sql` (phpMyAdmin o CLI). Ejemplo con MySQL CLI:

```powershell
# Crear la DB (ajusta usuario/host si hace falta)
>& 'C:\xampp\mysql\bin\mysql.exe' -u root -e "CREATE DATABASE IF NOT EXISTS tp_login CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
& 'C:\xampp\mysql\bin\mysql.exe' -u root tp_login < .\sql\schema.sql
```

2. Copiar `.env.example` a `.env` y actualizar las variables de conexión (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`) y `BASE_URL`.

3. Generar autoload con Composer (si lo usás):

```powershell
composer install
composer dump-autoload
```

4. Ejecutar con XAMPP (Apache) colocando el proyecto dentro de `htdocs` o con el servidor embebido de PHP:

```powershell
# Desde la carpeta tp-login-php
php -S 127.0.0.1:8000 -t public
```

Nota sobre correo (Mailer)
- `src/Service/Mailer.php` usa `mail()` como placeholder. En XAMPP/Windows lo habitual es configurar SMTP (o usar PHPMailer con credenciales SMTP). 
No se realizo la configuracion, esta opcional a implementar. 

Endpoints principales
- `public/login.php` — formulario y lógica de autenticación.
- `public/register.php` — formulario y lógica de registro.
- `public/reset_request.php` — solicitar reseteo (envía correo con token).
- `public/reset_password.php` — establecer nueva contraseña (valida token y expiración).
- `public/home.php` — página de inicio tras login; muestra panel admin si el usuario es `admin`.
- `public/logout.php` — cierra la sesión y redirige a `login.php`.

Notas de seguridad y límites del TP
- El proyecto está pensado como trabajo práctico; no es una solución lista para producción.
- No hay CSRF tokens aún, ni protección avanzada contra fuerza bruta (hay registro de eventos; se puede implementar bloqueo por IP/usuario).
- El Mailer es básico y debe configurarse para envío real.

Pruebas rápidas
- Registrar un usuario desde `/register.php`.
- Iniciar sesión desde `/login.php`.
- Solicitar reseteo desde `/reset_request.php` y, si no recibís mail, obtener el token desde la tabla `password_resets` y abrir `/reset_password.php?token=...`.
- Probar con el usuario con `role='admin'`, entra a `/home.php` para ver los eventos.

Restaurar base de datos completa con datos de ejemplo
--------------------------------------------------
En `sql/tp-login.sql` hay un volcado (dump) que incluye la estructura y algunos datos de prueba (usuarios y eventos). Para restaurarlo completamente:

1) Usando phpMyAdmin: importá el archivo `tp-login.sql` desde la pestaña Importar de la base de datos (o crear una base `tp_login` y luego importar sobre ella).

2) Usando MySQL/MariaDB CLI (ejemplo Windows/XAMPP):

```powershell
& 'C:\xampp\mysql\bin\mysql.exe' -u root -e "CREATE DATABASE IF NOT EXISTS tp_login CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
& 'C:\xampp\mysql\bin\mysql.exe' -u root tp_login < .\sql\tp-login.sql
```

Nota: el volcado `tp-login.sql` ya contiene datos de ejemplo (cuentas y eventos). Si restaurás este archivo no es necesario ejecutar `schema.sql` por separado.

Siguientes mejoras sugeridas
- Integrar PHPMailer y soporte SMTP para correo real.
- Añadir CSRF tokens, validación adicional y sanitización más estricta.
- Implementar paginación y filtros en el panel de eventos.
- Añadir bloqueo temporal por intentos fallidos consecutivos.

Si querés, actualizo el README con comandos y ejemplos adicionales (por ejemplo cómo crear un usuario admin desde SQL).  
