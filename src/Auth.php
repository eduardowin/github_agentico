<?php

declare(strict_types=1);

/**
 * Autenticación de usuarios con sesión PHP.
 * - Contraseñas con password_hash / password_verify (bcrypt).
 * - Límite de intentos fallidos por email+IP y por IP.
 * - Regenera el id de sesión al entrar (evita fijación de sesión).
 */
final class Auth
{
    private const MAX_ATTEMPTS_PER_EMAIL = 5;   // en la ventana de tiempo
    private const MAX_ATTEMPTS_PER_IP    = 20;
    private const WINDOW_MINUTES         = 15;

    /** Resultado: 'ok' | 'invalid' | 'throttled' */
    public static function attempt(string $email, string $password): string
    {
        $email = strtolower(trim($email));
        $ip    = client_ip();
        $db    = Database::connection();

        if (self::isThrottled($email, $ip)) {
            return 'throttled';
        }

        $stmt = $db->prepare('SELECT id, name, email, password_hash, is_active
                                FROM users WHERE LOWER(email) = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        // Si el usuario no existe verificamos igualmente contra un hash ficticio
        // para que el tiempo de respuesta no revele qué emails existen.
        $hash  = $user['password_hash'] ?? '$2y$10$Bdu3gfwSJAejmrUvU5jMC.uK9d74Ei5FXfborIx.5hbPDvysjKreO';
        $valid = password_verify($password, $hash) && $user && $user['is_active'];

        self::logAttempt($email, $ip, (bool) $valid);

        if (!$valid) {
            return 'invalid';
        }

        // Actualiza el hash si el algoritmo/coste ha cambiado
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            $db->prepare('UPDATE users SET password_hash = :h WHERE id = :id')
               ->execute(['h' => password_hash($password, PASSWORD_DEFAULT), 'id' => $user['id']]);
        }

        $db->prepare('UPDATE users SET last_login_at = NOW() WHERE id = :id')
           ->execute(['id' => $user['id']]);

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];

        return 'ok';
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    /** Usuario autenticado (cacheado por petición) o null. */
    public static function user(): ?array
    {
        static $user = false;

        if ($user !== false) {
            return $user;
        }
        if (empty($_SESSION['user_id'])) {
            return $user = null;
        }

        $stmt = Database::connection()->prepare(
            'SELECT id, name, email, created_at, last_login_at
               FROM users WHERE id = :id AND is_active = TRUE'
        );
        $stmt->execute(['id' => $_SESSION['user_id']]);
        $user = $stmt->fetch() ?: null;

        return $user;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    /** Crea un usuario (lo usa bin/create-user.php). */
    public static function createUser(string $name, string $email, string $password): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO users (name, email, password_hash)
             VALUES (:name, :email, :hash) RETURNING id'
        );
        $stmt->execute([
            'name'  => trim($name),
            'email' => strtolower(trim($email)),
            'hash'  => password_hash($password, PASSWORD_DEFAULT),
        ]);
        return (int) $stmt->fetchColumn();
    }

    private static function isThrottled(string $email, string $ip): bool
    {
        $stmt = Database::connection()->prepare(
            "SELECT
                COUNT(*) FILTER (WHERE LOWER(email) = :email) AS by_email,
                COUNT(*) AS by_ip
               FROM login_attempts
              WHERE success = FALSE
                AND ip_address = :ip
                AND attempted_at > NOW() - (:minutes || ' minutes')::interval"
        );
        $stmt->execute(['email' => $email, 'ip' => $ip, 'minutes' => (string) self::WINDOW_MINUTES]);
        $row = $stmt->fetch();

        return (int) $row['by_email'] >= self::MAX_ATTEMPTS_PER_EMAIL
            || (int) $row['by_ip'] >= self::MAX_ATTEMPTS_PER_IP;
    }

    private static function logAttempt(string $email, string $ip, bool $success): void
    {
        Database::connection()
            ->prepare('INSERT INTO login_attempts (email, ip_address, success) VALUES (:e, :ip, :s)')
            ->execute(['e' => substr($email, 0, 255), 'ip' => $ip, 's' => $success ? 'true' : 'false']);
    }
}
