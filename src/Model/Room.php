<?php
namespace App\Model;
use App\Core\Database;
use PDO;

class Room {
    public static function all(): array {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT * FROM rooms ORDER BY id DESC")->fetchAll();
    }

    public static function find(int $id): ?array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(string $title, float $price, string $imagePath, string $status = 'vacant'): bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO rooms (title, price, image_path, status) VALUES (:t, :p, :i, :s)");
        return $stmt->execute([':t'=>$title, ':p'=>$price, ':i'=>$imagePath, ':s'=>$status]);
    }

    public static function update(int $id, string $title, float $price, string $status, ?string $imagePath = null): bool {
        $pdo = Database::getConnection();
        if ($imagePath) {
            $stmt = $pdo->prepare("UPDATE rooms SET title=:t, price=:p, status=:s, image_path=:i WHERE id=:id");
            return $stmt->execute([':t'=>$title, ':p'=>$price, ':s'=>$status, ':i'=>$imagePath, ':id'=>$id]);
        } else {
            $stmt = $pdo->prepare("UPDATE rooms SET title=:t, price=:p, status=:s WHERE id=:id");
            return $stmt->execute([':t'=>$title, ':p'=>$price, ':s'=>$status, ':id'=>$id]);
        }
    }

    public static function delete(int $id): bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM rooms WHERE id = :id");
        return $stmt->execute([':id'=>$id]);
    }

    public static function filterByStatus(string $status): array {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM rooms WHERE status = :s ORDER BY id DESC");
        $stmt->execute([':s'=>$status]);
        return $stmt->fetchAll();
    }
}
