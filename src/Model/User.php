<?php
namespace App\Model;

use App\Core\Database;
use PDO;

class User {
    public static function findByUsername(string $username): ?array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u");
        $stmt->execute([':u' => $username]);
        return $stmt->fetch() ?: null;
    }

    public static function create(string $username, string $email, string $password): bool {
        $pdo = Database::getConnection();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (:u, :e, :p)");
        return $stmt->execute([':u'=>$username, ':e'=>$email, ':p'=>$hash]);
    }
}
