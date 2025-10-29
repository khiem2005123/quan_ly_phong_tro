<?php
namespace App\Core;

class Csrf {
    public static function generate(): string {
        if (!session_id()) session_start();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verify(?string $token): bool {
        if (!session_id()) session_start();
        return hash_equals($_SESSION['csrf_token'] ?? '', $token ?? '');
    }
}
