<?php
namespace App\Model;
use App\Core\Database;
use PDO;

class Tenant {
    public static function all(): array {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT * FROM tenants ORDER BY id DESC")->fetchAll();
    }

    public static function create(string $name, string $phone, string $idNo): bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO tenants (full_name, phone, identity_no) VALUES (:n, :p, :i)");
        return $stmt->execute([':n'=>$name, ':p'=>$phone, ':i'=>$idNo]);
    }
}
