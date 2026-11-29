-- Esquema inicial. Se ejecuta automáticamente la PRIMERA vez que arranca
-- el contenedor de PostgreSQL (cuando el volumen está vacío).

CREATE TABLE IF NOT EXISTS users (
    id             BIGSERIAL PRIMARY KEY,
    name           VARCHAR(120)  NOT NULL,
    email          VARCHAR(255)  NOT NULL,
    password_hash  VARCHAR(255)  NOT NULL,
    is_active      BOOLEAN       NOT NULL DEFAULT TRUE,
    created_at     TIMESTAMPTZ   NOT NULL DEFAULT NOW(),
    last_login_at  TIMESTAMPTZ
);

-- Email único sin distinguir mayúsculas/minúsculas
CREATE UNIQUE INDEX IF NOT EXISTS users_email_unique ON users (LOWER(email));

-- Registro de intentos de login (para limitar ataques de fuerza bruta)
CREATE TABLE IF NOT EXISTS login_attempts (
    id            BIGSERIAL PRIMARY KEY,
    email         VARCHAR(255) NOT NULL,
    ip_address    VARCHAR(45)  NOT NULL,
    success       BOOLEAN      NOT NULL DEFAULT FALSE,
    attempted_at  TIMESTAMPTZ  NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS login_attempts_lookup
    ON login_attempts (ip_address, attempted_at);
CREATE INDEX IF NOT EXISTS login_attempts_email
    ON login_attempts (LOWER(email), attempted_at);
