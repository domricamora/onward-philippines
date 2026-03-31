<?php
declare(strict_types=1);

final class Auth
{
    private static ?array $user = null;

    public static function start(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function currentUser(): ?array
    {
        self::start();

        if (self::$user !== null) {
            return self::$user;
        }

        if (empty($_SESSION['username'])) {
            return null;
        }

        global $conn;

        $hasOpenConnection = false;

        if ($conn instanceof mysqli) {
            try {
                $hasOpenConnection = @$conn->query('SELECT 1') !== false;
            } catch (Throwable $exception) {
                $hasOpenConnection = false;
            }
        }

        if (!$hasOpenConnection) {
            require __DIR__ . '/../../conn.php';
        }

        $statement = $conn->prepare(
            'SELECT employeeId, username, fullName, userLevel, dateRegistered, position, currentId
             FROM employeetbl
             WHERE username = ?
             LIMIT 1'
        );

        if (!$statement) {
            return null;
        }

        $statement->bind_param('s', $_SESSION['username']);
        $statement->execute();
        $result = $statement->get_result();
        $user = $result ? $result->fetch_assoc() : null;
        $statement->close();

        if (!$user) {
            return null;
        }

        self::$user = $user;
        self::hydrateSession($user);

        return self::$user;
    }

    public static function requireLogin(?float $maxUserLevel = null): array
    {
        $user = self::currentUser();

        if ($user === null) {
            self::redirect('../login.php');
        }

        if ($maxUserLevel !== null && (float) $user['userLevel'] > $maxUserLevel) {
            self::redirect('../system/index.php');
        }

        return $user;
    }

    public static function requireExactUserLevel(float $expectedLevel): array
    {
        $user = self::requireLogin();

        if ((float) $user['userLevel'] !== $expectedLevel) {
            self::redirect('../system/index.php');
        }

        return $user;
    }

    public static function login(array $user): void
    {
        self::start();
        session_regenerate_id(true);
        self::$user = $user;
        self::hydrateSession($user);
        $_SESSION['username'] = (string) ($user['username'] ?? '');
        unset($_SESSION['logout_token']);
    }

    public static function logoutToken(): string
    {
        self::start();

        if (empty($_SESSION['logout_token']) || !is_string($_SESSION['logout_token'])) {
            $_SESSION['logout_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['logout_token'];
    }

    public static function validateLogoutRequest(?string $token): bool
    {
        self::start();

        if (!is_string($token) || $token === '' || empty($_SESSION['logout_token'])) {
            return false;
        }

        return hash_equals((string) $_SESSION['logout_token'], $token);
    }

    public static function logout(): void
    {
        self::start();
        self::$user = null;

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'] ?: '/',
                $params['domain'] ?: '',
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        session_destroy();
        session_write_close();
    }

    private static function hydrateSession(array $user): void
    {
        $_SESSION['employeeId'] = $user['employeeId'];
        $_SESSION['fullName'] = $user['fullName'];
        $_SESSION['userLevel'] = $user['userLevel'];
        $_SESSION['dateRegistered'] = $user['dateRegistered'];
        $_SESSION['position'] = $user['position'];
        $_SESSION['currentId'] = $user['currentId'];
    }

    private static function redirect(string $location): void
    {
        header('Location: ' . $location);
        exit;
    }
}
