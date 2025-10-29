<?php
namespace App\Model;
use App\Core\Database;
use PDO;

class Contract {
    public static function all(): array {
        $pdo = Database::getConnection();
        $sql = "SELECT c.*, r.title AS room_title, t.full_name AS tenant_name
                FROM contracts c
                JOIN rooms r ON r.id = c.room_id
                JOIN tenants t ON t.id = c.tenant_id
                ORDER BY c.id DESC";
        return $pdo->query($sql)->fetchAll();
    }

    public static function create(int $roomId, int $tenantId, string $start, ?string $end, float $rent): bool {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO contracts (room_id, tenant_id, start_date, end_date, rent)
             VALUES (:r, :t, :s, :e, :rent)"
        );
        return $stmt->execute([':r'=>$roomId, ':t'=>$tenantId, ':s'=>$start, ':e'=>$end, ':rent'=>$rent]);
    }
}
