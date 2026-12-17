<?php
namespace App\Core;

use App\Models\UserModel;

class Auth
{
    private const COOKIE_NAME = 'remember_me';
    private const COOKIE_DAYS = 30;

    public static function login(array $user, bool $remember = false): void
    {
        // Prevent session fixation attacks
        session_regenerate_id(true);

        $_SESSION['user_id']  = (int)$user['id'];
        $_SESSION['username'] = $user['username'];

        if ($remember) {
            self::rememberMe((int)$user['id']);
        }
    }

    public static function rememberMe(int $userId): void
    {
        $rawToken  = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);

        $userModel = new UserModel();
        $userModel->updateRememberToken($userId, $tokenHash);

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        setcookie(self::COOKIE_NAME, $rawToken, [
            'expires'  => time() + (86400 * self::COOKIE_DAYS),
            'path'     => '/',
            'domain'   => '',
            'secure'   => $isHttps, // false on localhost HTTP, true on HTTPS
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    public static function validateRememberMe(): void
    {
        if (isset($_SESSION['user_id'])) {
            return;
        }

        if (empty($_COOKIE[self::COOKIE_NAME])) {
            return;
        }

        $rawToken  = $_COOKIE[self::COOKIE_NAME];
        $tokenHash = hash('sha256', $rawToken);

        $userModel = new UserModel();
        $user = $userModel->findByRememberToken($tokenHash);

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['user_id']  = (int)$user['id'];
            $_SESSION['username'] = $user['username'];
            // Rotate token on auto-login for extra security
            self::rememberMe((int)$user['id']);
        } else {
            // Invalid or stale cookie: clear it
            self::clearRememberCookie();
        }
    }

    public static function check(): bool
    {
        self::validateRememberMe();
        return isset($_SESSION['user_id']);
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        $userModel = new UserModel();
        return $userModel->findById((int)$_SESSION['user_id']);
    }

    public static function logout(): void
    {
        if (isset($_SESSION['user_id'])) {
            $userModel = new UserModel();
            $userModel->updateRememberToken((int)$_SESSION['user_id'], null);
        }

        self::clearRememberCookie();

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    private static function clearRememberCookie(): void
    {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        setcookie(self::COOKIE_NAME, '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        unset($_COOKIE[self::COOKIE_NAME]);
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Please log in to access that page.'];
            header('Location: index.php?route=/login');
            exit;
        }
    }

    public static function requireGuest(): void
    {
        if (self::check()) {
            header('Location: index.php?route=/');
            exit;
        }
    }
}