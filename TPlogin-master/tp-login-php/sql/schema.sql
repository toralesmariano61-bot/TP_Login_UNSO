-- Usuarios
CREATE TABLE IF NOT EXISTS users (
  id CHAR(36) PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  fullname VARCHAR(255) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  birthdate DATE NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  is_locked TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Inserción de usuarios de prueba (admin y usuario normal).
-- La contraseña es UNSO_Admin1$, hasheadas con bcrypt.

INSERT INTO users (id, email, fullname, password_hash, birthdate, role) VALUES
  ('1f3b9a2e-4d5c-4b2f-9a1a-1234567890ab', 'admin@example.com', 'Administrador', '$2y$10$aCa4lexWtEDdI0JWDtG2BekyGJ1kVumbLyJ0DFeT8nEjDkwhZ3lqu', '1990-01-01', 'admin'),
  ('2a4c8b7d-6e5f-4a3b-8c2b-abcdef123456', 'user@example.com', 'Usuario Normal', '$2y$10$aCa4lexWtEDdI0JWDtG2BekyGJ1kVumbLyJ0DFeT8nEjDkwhZ3lqu', '1995-05-05', 'user');


-- Tokens para reseteo de contraseña
CREATE TABLE IF NOT EXISTS password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id CHAR(36) NOT NULL,
  token CHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  used TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (user_id),
  CONSTRAINT fk_pr_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabla para auditar eventos de autenticación (login, registro, reset, etc.)
CREATE TABLE IF NOT EXISTS auth_events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id CHAR(36) NULL,
  event_type VARCHAR(100) NOT NULL,
  ip VARCHAR(45) NULL,
  user_agent VARCHAR(512) NULL,
  meta TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (user_id),
  INDEX (event_type)
) ENGINE=InnoDB;
