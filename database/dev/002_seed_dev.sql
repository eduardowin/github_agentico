-- SOLO DESARROLLO: usuario de prueba.
--   Email:      demo@orbita.local
--   Contraseña: demo1234
-- pgcrypto genera un hash bcrypt compatible con password_verify() de PHP.
-- Este archivo NO se monta en producción (docker-compose.prod.yml).

CREATE EXTENSION IF NOT EXISTS pgcrypto;

INSERT INTO users (name, email, password_hash)
VALUES ('Usuario Demo', 'demo@orbita.local', crypt('demo1234', gen_salt('bf', 10)))
ON CONFLICT DO NOTHING;
