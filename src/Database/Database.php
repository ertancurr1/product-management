<?php

namespace App\Database;

use PDO;
use PDOException;

class Database
{
    // Static instance - only one connection exists
    private static ?Database $instance = null;
    
    // The actual PDO connection
    private PDO $connection;

    // Private constructor - cannot use "new Database()" from outside
    private function __construct()
    {
        $config = require dirname(__DIR__, 2) . '/config/database.php';

        try {
            $dsn = sprintf(
                "mysql:host=%s;dbname=%s;charset=%s",
                $config['host'],
                $config['dbname'],
                $config['charset']
            );

            $this->connection = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            die("Database connection failed: " . $e->getMessage());
        }
    }

    // Get the single instance (create if doesn't exist)
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Get the PDO connection
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    // Prevent cloning
    private function __clone() {}

    // Prevent unserialization
    public function __wakeup()
    {
        throw new \Exception("Cannot unserialize singleton");
    }
}