<?php
namespace App\Core;
use PDO;
use PDOException;

class Database {
    private static $pdo = null;

    public static function getConnection(): PDO {
        if (self::$pdo) return self::$pdo;

        // ✅ Lấy trực tiếp từ $_ENV thay vì getenv()
        $host = $_ENV['DB_HOST'] ?? null;
        $port = $_ENV['DB_PORT'] ?? null;
        $db   = $_ENV['DB_NAME'] ?? null;
        $user = $_ENV['DB_USER'] ?? null;
        $pass = $_ENV['DB_PASS'] ?? null;

        if (!$host || !$port || !$db || !$user) {
            die("⚠️ Environment variables not loaded. Check .env path or syntax.");
        }

        $dsn = "pgsql:host=$host;port=$port;dbname=$db;";

        try {
            self::$pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }

        return self::$pdo;
    }
}
