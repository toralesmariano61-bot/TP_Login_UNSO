<?php
namespace App\Service;
use App\Model\User;
use App\Database\Database;
use PDO;

class AuthService
{
    public function register(array $data): array
    {
        $errors = [];
        if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email inválido.';
        }
        if (empty($data['fullname'])) $errors[] = 'Nombre requerido.';
        // Password policy: al menos 8 caracteres, 1 mayúscula, 1 minúscula, 1 número y 1 carácter especial
        $password = $data['password'] ?? '';
        $pwdPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
        if (empty($password)) {
            $errors[] = 'Password requerido.';
        } elseif (!preg_match($pwdPattern, $password)) {
            $errors[] = 'La contraseña debe tener al menos 8 caracteres e incluir mayúscula, minúscula, número y carácter especial.';
        }
        // Si se envió confirmación de contraseña, validar coincidencia
        if (isset($data['password_confirm']) && $data['password_confirm'] !== $password) {
            $errors[] = 'La confirmación de contraseña no coincide.';
        }
        if (empty($data['birthdate'])) $errors[] = 'Fecha de nacimiento requerida.';

        if (User::findByEmail($data['email'])) {
            $errors[] = 'El email ya está registrado.';
        }

        if ($errors) {
            // Log failed registration (no user_id available)
            $this->logEvent(null, 'register_failed', ['errors' => $errors]);
            return ['ok' => false, 'errors' => $errors];
        }

        $id = $this->uuidV4();
        $hash = password_hash($data['password'], PASSWORD_BCRYPT);
        $ok = User::create([
            'id' => $id,
            'email' => $data['email'],
            'fullname' => $data['fullname'],
            'password_hash' => $hash,
            'birthdate' => $data['birthdate'],
        ]);
        if ($ok) {
            $this->logEvent($id, 'register_success');
            return ['ok' => true, 'errors' => []];
        }
        $this->logEvent(null, 'register_failed', ['errors' => ['No se pudo crear el usuario.']]);
        return ['ok' => false, 'errors' => ['No se pudo crear el usuario.']];
    }

    public function login(string $email, string $password): ?array
    {
        $user = User::findByEmail($email);
        if (!$user) {
            // Log failed login - user not found
            $this->logEvent(null, 'login_failed', ['email' => $email, 'reason' => 'not_found']);
            return null;
        }
        if (!password_verify($password, $user['password_hash'])) {
            // Log failed login - invalid password
            $this->logEvent($user['id'], 'login_failed', ['email' => $email, 'reason' => 'invalid_password']);
            return null;
        }
        if (password_needs_rehash($user['password_hash'], PASSWORD_BCRYPT)) {
            User::updatePassword($user['id'], password_hash($password, PASSWORD_BCRYPT));
        }
        // Log successful login
        $this->logEvent($user['id'], 'login_success');
        // En un TP simple no implementamos sesiones completas aquí.
        return $user;
    }

    public function requestPasswordReset(string $email): void
    {
        $user = User::findByEmail($email);
        if (!$user) return;
        $pdo = Database::getConnection();
        $token = bin2hex(random_bytes(32));
        $expires = (new \DateTime('+1 hour'))->format('Y-m-d H:i:s');
        $stmt = $pdo->prepare('INSERT INTO password_resets (user_id, token, expires_at) VALUES (:uid, :token, :exp)');
        $stmt->execute(['uid' => $user['id'], 'token' => $token, 'exp' => $expires]);

        // Log password reset request
        $this->logEvent($user['id'], 'password_reset_requested', ['token' => $token]);

        $mailer = new Mailer();
        $base = getenv('BASE_URL') ?: 'http://localhost:8000';
        $link = $base . '/reset_password.php?token=' . $token;
        $body = "Haz solicitado restablecer tu contraseña. Haz clic en el enlace: <a href=\"{$link}\">Restablecer contraseña</a>";
        $mailer->send($user['email'], 'Restablecer contraseña', $body);
    }

    public function resetPassword(string $token, string $newPassword): bool
    {
        // Validar complejidad de nueva contraseña también
        $pwdPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
        if (!preg_match($pwdPattern, $newPassword)) {
            return false;
        }
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM password_resets WHERE token = :token AND used = 0 LIMIT 1');
        $stmt->execute(['token' => $token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            // Log failed reset attempt (unknown token)
            $this->logEvent(null, 'password_reset_failed', ['token' => $token, 'reason' => 'invalid_token']);
            return false;
        }
        if (!$row) return false;
        if (new \DateTime() > new \DateTime($row['expires_at'])) return false;
        // Update password
        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $pdo->beginTransaction();
        try {
            $uStmt = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
            $uStmt->execute(['hash' => $hash, 'id' => $row['user_id']]);
            $mStmt = $pdo->prepare('UPDATE password_resets SET used = 1 WHERE id = :id');
            $mStmt->execute(['id' => $row['id']]);
            $pdo->commit();
            // Log successful reset
            $this->logEvent($row['user_id'], 'password_reset_success', ['reset_id' => $row['id']]);
            return true;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            // Log failure
            $this->logEvent($row['user_id'] ?? null, 'password_reset_failed', ['error' => $e->getMessage()]);
            return false;
        }
    }

    private function logEvent(?string $userId, string $eventType, array $meta = []): void
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare('INSERT INTO auth_events (user_id, event_type, ip, user_agent, meta) VALUES (:uid, :etype, :ip, :ua, :meta)');
            $ip = $_SERVER['REMOTE_ADDR'] ?? null;
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;
            $stmt->execute([
                'uid' => $userId,
                'etype' => $eventType,
                'ip' => $ip,
                'ua' => $ua,
                'meta' => $meta ? json_encode($meta, JSON_UNESCAPED_UNICODE) : null,
            ]);
        } catch (\Throwable $e) {
            // No interrumpir el flujo por fallo en logging; en producción se debería manejar.
        }
    }

    private function uuidV4(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
