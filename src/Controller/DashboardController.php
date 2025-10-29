<?php
namespace App\Controller;

use App\Core\View;
use App\Core\Etag;
use App\Core\Database;
use PDO;

class DashboardController {
    public function index(): void {
        $pdo = Database::getConnection();

        // Tổng số phòng
        $roomsTotal = $pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();

        // Phòng theo trạng thái
        $stats = $pdo->query("
            SELECT status, COUNT(*) as count 
            FROM rooms 
            GROUP BY status
        ")->fetchAll(PDO::FETCH_KEY_PAIR);

        // Hợp đồng còn hiệu lực
        $contractsActive = $pdo->query("
            SELECT COUNT(*) FROM contracts 
            WHERE NOW() BETWEEN start_date AND end_date
        ")->fetchColumn();

        // Tổng doanh thu tháng hiện tại
        $revenueMonth = $pdo->query("
            SELECT COALESCE(SUM(amount), 0)
            FROM invoices 
            WHERE DATE_PART('month', created_at) = DATE_PART('month', NOW())
            AND DATE_PART('year', created_at) = DATE_PART('year', NOW())
        ")->fetchColumn();

        $body = View::render('dashboard/index', [
            'roomsTotal' => $roomsTotal,
            'stats' => $stats,
            'contractsActive' => $contractsActive,
            'revenueMonth' => $revenueMonth
        ]);

        // Gắn caching ETag
        Etag::handle($body);

        echo $body;
    }
}
