<?php
require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Core\Database;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

echo "<h2>🔍 Kiểm tra biến môi trường:</h2>";
echo "<pre>";
var_dump([
    'DB_HOST' => getenv('DB_HOST'),
    'DB_PORT' => getenv('DB_PORT'),
    'DB_NAME' => getenv('DB_NAME'),
    'DB_USER' => getenv('DB_USER'),
    'DB_PASS' => getenv('DB_PASS'),
]);
echo "</pre>";

try {
    $pdo = Database::getConnection();
    echo "<h2>✅ Kết nối Database thành công!</h2>";
} catch (Exception $e) {
    echo "<h2>❌ Lỗi khi kết nối Database:</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}
