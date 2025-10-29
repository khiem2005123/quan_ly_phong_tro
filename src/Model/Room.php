<?php
namespace App\Model;
use App\Core\Database;
use PDO;

class Room {
    public static function all(): array {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT * FROM rooms ORDER BY id DESC")->fetchAll();
    }

    public static function create(string $title, float $price, string $imagePath): bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO rooms (title, price, image_path) VALUES (:t,:p,:i)");
        return $stmt->execute([':t'=>$title, ':p'=>$price, ':i'=>$imagePath]);
    }
}
