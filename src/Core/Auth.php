<?php
namespace App\Core;

class Auth {
    public static function check(): bool {
        if (!session_id()) session_start();
        return isset($_SESSION['user']);
    }

    public static function user(): ?array {
        if (!session_id()) session_start();
        return $_SESSION['user'] ?? null;
    }

    public static function requireLogin(): void {
        if (!self::check()) {
            header('Location: /login');
            exit;
        }
    }

    public static function logout(): void {
        if (!session_id()) session_start();
        session_destroy();
    }
}
