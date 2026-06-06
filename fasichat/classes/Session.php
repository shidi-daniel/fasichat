<?php
/**
 * Wrapper sécurisé autour des sessions PHP.
 */
class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    public static function login(Utilisateur $u): void
    {
        self::start();
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u->getId();
    }

    public static function logout(): void
    {
        self::start();
        $_SESSION = [];
        session_destroy();
    }

    public static function user(): ?Utilisateur
    {
        self::start();
        if (empty($_SESSION['user_id'])) return null;
        return Utilisateur::findById((int)$_SESSION['user_id']);
    }

    public static function requireLogin(): Utilisateur
    {
        $u = self::user();
        if (!$u) { header('Location: /fasichat/public/login.php'); exit; }
        return $u;
    }

    public static function requireRole(string ...$roles): Utilisateur
    {
        $u = self::requireLogin();
        if (!in_array($u->getRole(), $roles, true)) {
            http_response_code(403);
            exit('Accès refusé.');
        }
        return $u;
    }
}
